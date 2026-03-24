<?php

namespace App\Http\Controllers;

use App\Events\BotStatusUpdated;
use App\Models\TelegramBot;
use App\Models\Company;
use App\Models\User;
use App\Services\TelegramBotService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TelegramBotController extends Controller
{
    use AuthorizesRequests;

    protected $telegramService;

    public function __construct(TelegramBotService $telegramService)
    {
        $this->telegramService = $telegramService;
    }

    public function index()
    {
        $user = auth()->user();

        $bots = TelegramBot::with(['company', 'groups'])
            ->whereIn('id', $user->accessibleBotIds())
            ->paginate(15);

        return view('bots.index', compact('bots'));
    }

    public function create()
    {
        $companies = auth()->user()->isSuperAdmin()
            ? Company::all()
            : Company::where('id', auth()->user()->company_id)->get();

        return view('bots.create', compact('companies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'name' => 'required|string|max:255',
            'bot_token' => 'required|string',
            'is_active' => 'boolean',
        ]);

        try {
            $telegramResponse = Http::get("https://api.telegram.org/bot{$validated['bot_token']}/getMe");

            if (!$telegramResponse->successful()) {
                return back()
                    ->withInput()
                    ->withErrors(['bot_token' => 'Invalid bot token. Please check and try again.']);
            }

            $botInfo = $telegramResponse->json();
            $botUsername = $botInfo['result']['username'] ?? null;

            $bot = TelegramBot::create([
                'company_id' => $validated['company_id'],
                'name' => $validated['name'],
                'bot_token' => $validated['bot_token'],
                'bot_username' => $botUsername,
                'is_active' => $request->boolean('is_active', true),
                'webhook_token' => Str::random(64),
            ]);

            foreach ($this->recipientUserIdsForCompany((int) $bot->company_id) as $recipientUserId) {
                event(new BotStatusUpdated(
                    userId: $recipientUserId,
                    bot_id: (int) $bot->id,
                    status: $bot->is_active ? 'active' : 'inactive',
                    name: (string) $bot->name,
                ));
            }

            try {
                $this->telegramService->setWebhook($bot);
                $webhookMessage = 'Bot created and webhook configured successfully!';
            } catch (\Exception $e) {
                \Log::warning('Webhook setup failed: ' . $e->getMessage());
                $webhookMessage = 'Bot created successfully! Webhook will be configured in production.';
            }

            return redirect()->route('bots.index')
                ->with('success', $webhookMessage);

        } catch (\Exception $e) {
            \Log::error('Bot creation failed: ' . $e->getMessage());

            return back()
                ->withInput()
                ->withErrors(['error' => 'Failed to create bot: ' . $e->getMessage()]);
        }
    }

    public function show(TelegramBot $bot)
    {
        $this->authorizeAccess($bot);
        $bot->load(['company', 'groups', 'keywords']);

        return view('bots.show', compact('bot'));
    }

    public function edit(TelegramBot $bot)
    {
        $this->authorizeAccess($bot);

        $companies = auth()->user()->isSuperAdmin()
            ? Company::all()
            : Company::where('id', auth()->user()->company_id)->get();

        return view('bots.edit', compact('bot', 'companies'));
    }

    public function update(Request $request, TelegramBot $bot)
    {
        $this->authorizeAccess($bot);

        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'name' => 'required|string|max:255',
            'bot_token' => 'required|string',
            'is_active' => 'boolean',
        ]);

        try {
            if ($bot->bot_token !== $validated['bot_token']) {
                $telegramResponse = Http::get("https://api.telegram.org/bot{$validated['bot_token']}/getMe");

                if (!$telegramResponse->successful()) {
                    return back()
                        ->withInput()
                        ->withErrors(['bot_token' => 'Invalid bot token.']);
                }

                $botInfo = $telegramResponse->json();
                $validated['bot_username'] = $botInfo['result']['username'] ?? null;
            }

            $bot->update([
                'company_id' => $validated['company_id'],
                'name' => $validated['name'],
                'bot_token' => $validated['bot_token'],
                'bot_username' => $validated['bot_username'] ?? $bot->bot_username,
                'is_active' => $request->boolean('is_active'),
            ]);

            if ($bot->wasChanged('is_active')) {
                foreach ($this->recipientUserIdsForCompany((int) $bot->company_id) as $recipientUserId) {
                    event(new BotStatusUpdated(
                        userId: $recipientUserId,
                        bot_id: (int) $bot->id,
                        status: $bot->is_active ? 'active' : 'inactive',
                        name: (string) $bot->name,
                    ));
                }
            }

            if ($bot->wasChanged('bot_token')) {
                try {
                    $this->telegramService->setWebhook($bot);
                } catch (\Exception $e) {
                    \Log::warning('Webhook setup failed: ' . $e->getMessage());
                }
            }

            return redirect()->route('bots.index')
                ->with('success', 'Bot updated successfully!');

        } catch (\Exception $e) {
            \Log::error('Bot update failed: ' . $e->getMessage());

            return back()
                ->withInput()
                ->withErrors(['error' => 'Failed to update bot.']);
        }
    }

    public function destroy(TelegramBot $bot)
    {
        $this->authorizeAccess($bot);

        try {
            $bot->delete();
            return redirect()->route('bots.index')
                ->with('success', 'Bot deleted successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to delete bot.']);
        }
    }

    public function resetWebhook(TelegramBot $bot)
    {
        $this->authorizeAccess($bot);

        try {
            $this->telegramService->setWebhook($bot);
            return back()->with('success', 'Webhook reset successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to reset webhook.']);
        }
    }

    public function getWebhookInfo(TelegramBot $bot)
    {
        $this->authorizeAccess($bot);

        try {
            $telegram = new \Telegram\Bot\Api($bot->bot_token);
            $webhookInfo = $telegram->getWebhookInfo();

            return response()->json([
                'success' => true,
                'webhook' => [
                    'url' => $webhookInfo->get('url'),
                    'has_custom_certificate' => $webhookInfo->get('has_custom_certificate'),
                    'pending_update_count' => $webhookInfo->get('pending_update_count'),
                    'last_error_date' => $webhookInfo->get('last_error_date'),
                    'last_error_message' => $webhookInfo->get('last_error_message'),
                ],
                'expected_url' => route('telegram.webhook', ['webhook_token' => $bot->webhook_token]),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function setWebhook(TelegramBot $bot)
    {
        $this->authorizeAccess($bot);

        try {
            $this->telegramService->setWebhook($bot);
            return back()->with('success', 'Webhook configured successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to set webhook: ' . $e->getMessage()]);
        }
    }

    /**
     * Check if the current user can access this bot.
     */
    private function authorizeAccess(TelegramBot $bot): void
    {
        $user = auth()->user();
        if (!in_array($bot->id, $user->accessibleBotIds())) {
            abort(403, 'You do not have access to this bot.');
        }
    }

    private function recipientUserIdsForCompany(int $companyId): array
    {
        return User::query()
            ->where(function ($query) use ($companyId) {
                $query->where('company_id', $companyId)
                    ->orWhere('role', 'super_admin');
            })
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }
}
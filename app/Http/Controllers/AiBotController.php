<?php

namespace App\Http\Controllers;

use App\Models\AiBot;
use App\Models\AiBotDetectedChat;
use App\Models\AiBotGroup;
use App\Models\AiBotKeyword;
use App\Models\AiBotLog;
use App\Models\Company;
use App\Services\AiBotService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AiBotController extends Controller
{
    protected AiBotService $service;

    public function __construct(AiBotService $service)
    {
        $this->service = $service;
    }

    // ═══════════════════════════════════════
    // OVERVIEW
    // ═══════════════════════════════════════

    public function index()
    {
        $user   = auth()->user();
        $botIds = $this->accessibleBotIds($user);

        $bots = AiBot::with(['company', 'groups'])
            ->withCount(['keywords', 'logs'])
            ->whereIn('id', $botIds)
            ->get();

        $groups = AiBotGroup::with('aiBot')
            ->whereIn('ai_bot_id', $botIds)
            ->whereNull('message_thread_id')
            ->get();

        $stats = [
            'total_bots'      => $bots->count(),
            'total_groups'    => $groups->count(),
            'total_keywords'  => AiBotKeyword::whereIn('ai_bot_id', $botIds)->count(),
            'active_keywords' => AiBotKeyword::whereIn('ai_bot_id', $botIds)->where('is_active', true)->count(),
            'total_logs'      => AiBotLog::whereIn('ai_bot_id', $botIds)->count(),
            'today_replies'   => AiBotLog::whereIn('ai_bot_id', $botIds)
                ->whereIn('action', ['replied', 'ai_replied'])
                ->whereDate('created_at', today())->count(),
            'ai_replies'      => AiBotLog::whereIn('ai_bot_id', $botIds)->where('action', 'ai_replied')->count(),
            'total_ai_tokens' => AiBot::whereIn('id', $botIds)->sum('ai_total_tokens_used'),
        ];

        return view('ai-bot.index', compact('bots', 'groups', 'stats'));
    }

    // ═══════════════════════════════════════
    // BOTS CRUD
    // ═══════════════════════════════════════

    public function botsCreate()
    {
        $companies = auth()->user()->isSuperAdmin()
            ? Company::all()
            : Company::where('id', auth()->user()->company_id)->get();

        $aiModels = config('aibot.models', []);

        return view('ai-bot.bots.create', compact('companies', 'aiModels'));
    }

    public function botsStore(Request $request)
    {
        $validated = $request->validate([
            'company_id'              => 'required|exists:companies,id',
            'name'                    => 'required|string|max:255',
            'bot_token'               => 'required|string',
            'welcome_message'         => 'nullable|string|max:2000',
            'default_reply'           => 'nullable|string|max:2000',
            'respond_in_groups'       => 'nullable|boolean',
            'respond_in_private'      => 'nullable|boolean',
            'auto_delete_logs_days'   => 'nullable|integer|min:1|max:365',
            // AI fields
            'ai_provider'             => 'nullable|in:gemini,openai',
            'ai_api_token'            => 'nullable|string',
            'ai_model'                => 'nullable|string|max:100',
            'ai_system_instruction'   => 'nullable|string|max:10000',
            'ai_knowledge_base'       => 'nullable|string|max:100000',
            'ai_knowledge_file'       => 'nullable|file|max:10240|mimes:txt,pdf,md,csv,json',
            'ai_use_global_token'     => 'nullable|boolean',
            'ai_max_tokens'           => 'nullable|integer|min:100|max:8000',
            'ai_temperature'          => 'nullable|numeric|min:0|max:2',
        ]);

        $tgResponse = Http::get("https://api.telegram.org/bot{$validated['bot_token']}/getMe");
        if (!$tgResponse->successful() || !($tgResponse->json('ok') ?? false)) {
            return back()->withInput()->withErrors(['bot_token' => 'Invalid bot token.']);
        }

        $botUsername = $tgResponse->json('result.username');

        // Handle knowledge file upload
        $knowledgeFilePath = null;
        $knowledgeFileName = null;
        if ($request->hasFile('ai_knowledge_file')) {
            $file = $request->file('ai_knowledge_file');
            $knowledgeFilePath = $file->store('ai_bot_knowledge', 'public');
            $knowledgeFileName = $file->getClientOriginalName();
        }

        // ─── FIX: Correctly resolve ai_use_global_token from form ───
        // The form sends '1' (string) when checked, '0' when hidden input only.
        // We read it as integer from raw input to avoid Alpine.js double-submit issues.
        $useGlobalToken = (int) $request->input('ai_use_global_token', 0) === 1;

        // ─── FIX: Only save own token if NOT using global token ───
        $aiApiToken = null;
        if (!$useGlobalToken) {
            $rawToken = trim($request->input('ai_api_token', ''));
            $aiApiToken = $rawToken !== '' ? $rawToken : null;
        }

        // ─── FIX: Validate that a token exists when provider is set ───
        $aiProvider = $validated['ai_provider'] ?? null;
        if ($aiProvider && !$useGlobalToken && empty($aiApiToken)) {
            return back()->withInput()->withErrors([
                'ai_api_token' => 'Please provide an API token, or enable "Use Global Token".',
            ]);
        }

        $bot = AiBot::create([
            'company_id'              => $validated['company_id'],
            'name'                    => $validated['name'],
            'bot_token'               => $validated['bot_token'],
            'bot_username'            => $botUsername,
            'webhook_token'           => Str::random(64),
            'is_active'               => true,
            'welcome_message'         => $validated['welcome_message'] ?? null,
            'default_reply'           => $validated['default_reply'] ?? null,
            'respond_in_groups'       => $request->boolean('respond_in_groups', true),
            'respond_in_private'      => $request->boolean('respond_in_private', true),
            'auto_delete_logs_days'   => $validated['auto_delete_logs_days'] ?? null,
            // AI fields
            'ai_provider'             => $aiProvider,
            'ai_api_token'            => $aiApiToken,
            'ai_model'                => $validated['ai_model'] ?? null,
            'ai_system_instruction'   => $validated['ai_system_instruction'] ?? null,
            'ai_knowledge_base'       => $validated['ai_knowledge_base'] ?? null,
            'ai_knowledge_file_path'  => $knowledgeFilePath,
            'ai_knowledge_file_name'  => $knowledgeFileName,
            'ai_use_global_token'     => $useGlobalToken,
            'ai_max_tokens'           => $validated['ai_max_tokens'] ?? 1000,
            'ai_temperature'          => $validated['ai_temperature'] ?? 0.7,
        ]);

        Log::info('AiBot created', [
            'bot_id'           => $bot->id,
            'ai_provider'      => $aiProvider,
            'use_global_token' => $useGlobalToken,
            'has_own_token'    => !empty($aiApiToken),
        ]);

        $result = $this->service->setWebhook($bot);

        $msg = "AI Bot created successfully!";
        if ($result['success']) {
            $msg .= " Webhook configured.";
        } else {
            $msg .= " Webhook setup note: " . $result['message'];
        }

        return redirect()->route('ai-bot.index')->with('success', $msg);
    }

    public function botsEdit(AiBot $bot)
    {
        $this->authorizeBot($bot);
        $companies = auth()->user()->isSuperAdmin()
            ? Company::all()
            : Company::where('id', auth()->user()->company_id)->get();

        $aiModels = config('aibot.models', []);

        return view('ai-bot.bots.edit', compact('bot', 'companies', 'aiModels'));
    }

    public function botsUpdate(Request $request, AiBot $bot)
    {
        $this->authorizeBot($bot);

        $validated = $request->validate([
            'name'                    => 'required|string|max:255',
            'is_active'               => 'nullable|boolean',
            'welcome_message'         => 'nullable|string|max:2000',
            'default_reply'           => 'nullable|string|max:2000',
            'respond_in_groups'       => 'nullable|boolean',
            'respond_in_private'      => 'nullable|boolean',
            'auto_delete_logs_days'   => 'nullable|integer|min:1|max:365',
            // AI fields
            'ai_provider'             => 'nullable|in:gemini,openai',
            'ai_api_token'            => 'nullable|string',
            'ai_model'                => 'nullable|string|max:100',
            'ai_system_instruction'   => 'nullable|string|max:10000',
            'ai_knowledge_base'       => 'nullable|string|max:100000',
            'ai_knowledge_file'       => 'nullable|file|max:10240|mimes:txt,pdf,md,csv,json',
            'remove_knowledge_file'   => 'nullable|boolean',
            'ai_use_global_token'     => 'nullable|boolean',
            'ai_max_tokens'           => 'nullable|integer|min:100|max:8000',
            'ai_temperature'          => 'nullable|numeric|min:0|max:2',
        ]);

        // Handle knowledge file
        $knowledgeFilePath = $bot->ai_knowledge_file_path;
        $knowledgeFileName = $bot->ai_knowledge_file_name;

        if ($request->boolean('remove_knowledge_file') && $knowledgeFilePath) {
            Storage::disk('public')->delete($knowledgeFilePath);
            $knowledgeFilePath = null;
            $knowledgeFileName = null;
        }

        if ($request->hasFile('ai_knowledge_file')) {
            if ($bot->ai_knowledge_file_path) {
                Storage::disk('public')->delete($bot->ai_knowledge_file_path);
            }
            $file = $request->file('ai_knowledge_file');
            $knowledgeFilePath = $file->store('ai_bot_knowledge', 'public');
            $knowledgeFileName = $file->getClientOriginalName();
        }

        // ─── FIX: Correctly resolve ai_use_global_token from raw input ───
        $useGlobalToken = (int) $request->input('ai_use_global_token', 0) === 1;

        $aiProvider = $validated['ai_provider'] ?? null;

        // ─── FIX: Resolve the AI token correctly ───
        if (!$aiProvider) {
            // Provider cleared — wipe token too
            $aiApiToken = null;
        } elseif ($useGlobalToken) {
            // Using global token — clear own token from DB
            $aiApiToken = null;
        } else {
            // Using own token
            $rawToken = trim($request->input('ai_api_token', ''));
            if ($rawToken !== '') {
                // New token submitted — use it
                $aiApiToken = $rawToken;
            } else {
                // Empty field — keep the existing token
                $aiApiToken = $bot->ai_api_token;
            }
        }

        // ─── FIX: Validate token presence when provider is set and not using global ───
        if ($aiProvider && !$useGlobalToken && empty($aiApiToken)) {
            return back()->withInput()->withErrors([
                'ai_api_token' => 'Please provide an API token, or enable "Use Global Token".',
            ]);
        }

        $bot->update([
            'name'                    => $validated['name'],
            'is_active'               => $request->boolean('is_active', true),
            'welcome_message'         => $validated['welcome_message'],
            'default_reply'           => $validated['default_reply'],
            'respond_in_groups'       => $request->boolean('respond_in_groups', true),
            'respond_in_private'      => $request->boolean('respond_in_private', true),
            'auto_delete_logs_days'   => $validated['auto_delete_logs_days'],
            // AI fields
            'ai_provider'             => $aiProvider,
            'ai_api_token'            => $aiApiToken,
            'ai_model'                => $validated['ai_model'] ?? null,
            'ai_system_instruction'   => $validated['ai_system_instruction'],
            'ai_knowledge_base'       => $validated['ai_knowledge_base'],
            'ai_knowledge_file_path'  => $knowledgeFilePath,
            'ai_knowledge_file_name'  => $knowledgeFileName,
            'ai_use_global_token'     => $useGlobalToken,
            'ai_max_tokens'           => $validated['ai_max_tokens'] ?? 1000,
            'ai_temperature'          => $validated['ai_temperature'] ?? 0.7,
        ]);

        Log::info('AiBot updated', [
            'bot_id'           => $bot->id,
            'ai_provider'      => $aiProvider,
            'use_global_token' => $useGlobalToken,
            'has_own_token'    => !empty($aiApiToken),
        ]);

        return redirect()->route('ai-bot.index')->with('success', 'Bot updated.');
    }

    public function botsDestroy(AiBot $bot)
    {
        $this->authorizeBot($bot);
        $this->service->removeWebhook($bot);

        // Clean up knowledge file
        if ($bot->ai_knowledge_file_path) {
            Storage::disk('public')->delete($bot->ai_knowledge_file_path);
        }

        $bot->delete();

        return redirect()->route('ai-bot.index')->with('success', 'Bot deleted.');
    }

    public function botsSetWebhook(AiBot $bot)
    {
        $this->authorizeBot($bot);
        $result = $this->service->setWebhook($bot);

        return back()->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    // ═══════════════════════════════════════
    // KEYWORDS CRUD
    // ═══════════════════════════════════════

    public function keywordsIndex(Request $request)
    {
        $user   = auth()->user();
        $botIds = $this->accessibleBotIds($user);

        $query = AiBotKeyword::with('aiBot')
            ->whereIn('ai_bot_id', $botIds);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('keyword', 'like', "%{$s}%")
                  ->orWhere('reply_text', 'like', "%{$s}%");
            });
        }

        if ($request->filled('bot_id')) $query->where('ai_bot_id', $request->bot_id);
        if ($request->filled('match_type')) $query->where('match_type', $request->match_type);
        if ($request->filled('reply_type')) $query->where('reply_type', $request->reply_type);
        if ($request->has('active')) $query->where('is_active', $request->boolean('active'));

        $keywords = $query->orderByDesc('priority')->orderByDesc('hit_count')->paginate(20);

        $bots = AiBot::whereIn('id', $botIds)->get();

        $stats = [
            'total'       => AiBotKeyword::whereIn('ai_bot_id', $botIds)->count(),
            'active'      => AiBotKeyword::whereIn('ai_bot_id', $botIds)->where('is_active', true)->count(),
            'total_hits'  => AiBotKeyword::whereIn('ai_bot_id', $botIds)->sum('hit_count'),
            'ai_keywords' => AiBotKeyword::whereIn('ai_bot_id', $botIds)->where('reply_type', 'ai')->count(),
        ];

        return view('ai-bot.keywords.index', compact('keywords', 'bots', 'stats'));
    }

    public function keywordsCreate(Request $request)
    {
        $user   = auth()->user();
        $botIds = $this->accessibleBotIds($user);
        $bots   = AiBot::whereIn('id', $botIds)->where('is_active', true)->get();

        return view('ai-bot.keywords.create', compact('bots'));
    }

    public function keywordsStore(Request $request)
    {
        $validated = $request->validate([
            'ai_bot_id'               => 'required|exists:ai_bots,id',
            'keyword'                 => 'required|string|max:500',
            'match_type'              => 'required|in:exact,contains,starts_with,regex',
            'case_sensitive'          => 'nullable|boolean',
            'reply_type'              => 'required|in:text,image,video,audio,file,ai',
            'reply_text'              => 'nullable|string|max:4000',
            'reply_media'             => 'nullable|file|max:51200',
            'ai_instruction_override' => 'nullable|string|max:5000',
            'priority'                => 'nullable|integer|min:0|max:999',
            'is_active'               => 'nullable|boolean',
            'respond_in_groups'       => 'nullable|boolean',
            'respond_in_private'      => 'nullable|boolean',
            'buttons'                 => 'nullable|json',
        ]);

        $bot = AiBot::findOrFail($validated['ai_bot_id']);
        $this->authorizeBot($bot);

        $mediaPath     = null;
        $mediaOrigName = null;
        $mediaMime     = null;
        $mediaSize     = null;

        if ($request->hasFile('reply_media')) {
            $file          = $request->file('reply_media');
            $mediaPath     = $file->store('ai_bot_media', 'public');
            $mediaOrigName = $file->getClientOriginalName();
            $mediaMime     = $file->getMimeType();
            $mediaSize     = $file->getSize();
        }

        $buttons = null;
        if (!empty($validated['buttons'])) {
            $decoded = json_decode($validated['buttons'], true);
            if (is_array($decoded)) {
                $buttons = $this->processButtonUploads($decoded, $request);
            }
        }

        AiBotKeyword::create([
            'ai_bot_id'                 => $bot->id,
            'company_id'                => $bot->company_id,
            'keyword'                   => $validated['keyword'],
            'match_type'                => $validated['match_type'],
            'case_sensitive'            => $request->boolean('case_sensitive', false),
            'reply_type'                => $validated['reply_type'],
            'reply_text'                => $validated['reply_text'],
            'reply_media_path'          => $mediaPath,
            'reply_media_original_name' => $mediaOrigName,
            'reply_media_mime'          => $mediaMime,
            'reply_media_size'          => $mediaSize,
            'ai_instruction_override'   => $validated['ai_instruction_override'] ?? null,
            'buttons'                   => $buttons,
            'priority'                  => $validated['priority'] ?? 0,
            'is_active'                 => $request->boolean('is_active', true),
            'respond_in_groups'         => $request->boolean('respond_in_groups', true),
            'respond_in_private'        => $request->boolean('respond_in_private', true),
        ]);

        return redirect()->route('ai-bot.keywords.index')->with('success', 'Keyword created!');
    }

    public function keywordsEdit(AiBotKeyword $keyword)
    {
        $this->authorizeKeyword($keyword);

        $user   = auth()->user();
        $botIds = $this->accessibleBotIds($user);
        $bots   = AiBot::whereIn('id', $botIds)->where('is_active', true)->get();

        return view('ai-bot.keywords.edit', compact('keyword', 'bots'));
    }

    public function keywordsUpdate(Request $request, AiBotKeyword $keyword)
    {
        $this->authorizeKeyword($keyword);

        $validated = $request->validate([
            'keyword'                 => 'required|string|max:500',
            'match_type'              => 'required|in:exact,contains,starts_with,regex',
            'case_sensitive'          => 'nullable|boolean',
            'reply_type'              => 'required|in:text,image,video,audio,file,ai',
            'reply_text'              => 'nullable|string|max:4000',
            'reply_media'             => 'nullable|file|max:51200',
            'remove_media'            => 'nullable|boolean',
            'ai_instruction_override' => 'nullable|string|max:5000',
            'priority'                => 'nullable|integer|min:0|max:999',
            'is_active'               => 'nullable|boolean',
            'respond_in_groups'       => 'nullable|boolean',
            'respond_in_private'      => 'nullable|boolean',
            'buttons'                 => 'nullable|json',
        ]);

        $mediaPath     = $keyword->reply_media_path;
        $mediaOrigName = $keyword->reply_media_original_name;
        $mediaMime     = $keyword->reply_media_mime;
        $mediaSize     = $keyword->reply_media_size;

        if ($request->boolean('remove_media') && $mediaPath) {
            Storage::disk('public')->delete($mediaPath);
            $mediaPath     = null;
            $mediaOrigName = null;
            $mediaMime     = null;
            $mediaSize     = null;
        }

        if ($request->hasFile('reply_media')) {
            if ($keyword->reply_media_path) {
                Storage::disk('public')->delete($keyword->reply_media_path);
            }
            $file          = $request->file('reply_media');
            $mediaPath     = $file->store('ai_bot_media', 'public');
            $mediaOrigName = $file->getClientOriginalName();
            $mediaMime     = $file->getMimeType();
            $mediaSize     = $file->getSize();
        }

        $buttons = $keyword->buttons;
        if ($request->has('buttons')) {
            if (empty($validated['buttons'])) {
                $buttons = null;
            } else {
                $decoded = json_decode($validated['buttons'], true);
                if (is_array($decoded)) {
                    $buttons = $this->processButtonUploads($decoded, $request);
                }
            }
        }

        $keyword->update([
            'keyword'                   => $validated['keyword'],
            'match_type'                => $validated['match_type'],
            'case_sensitive'            => $request->boolean('case_sensitive', false),
            'reply_type'                => $validated['reply_type'],
            'reply_text'                => $validated['reply_text'],
            'reply_media_path'          => $mediaPath,
            'reply_media_original_name' => $mediaOrigName,
            'reply_media_mime'          => $mediaMime,
            'reply_media_size'          => $mediaSize,
            'ai_instruction_override'   => $validated['ai_instruction_override'] ?? null,
            'buttons'                   => $buttons,
            'priority'                  => $validated['priority'] ?? 0,
            'is_active'                 => $request->boolean('is_active', true),
            'respond_in_groups'         => $request->boolean('respond_in_groups', true),
            'respond_in_private'        => $request->boolean('respond_in_private', true),
        ]);

        return redirect()->route('ai-bot.keywords.index')->with('success', 'Keyword updated.');
    }

    public function keywordsDestroy(AiBotKeyword $keyword)
    {
        $this->authorizeKeyword($keyword);

        if ($keyword->reply_media_path) {
            Storage::disk('public')->delete($keyword->reply_media_path);
        }

        if ($keyword->buttons && is_array($keyword->buttons)) {
            foreach ($keyword->buttons as $btn) {
                if (!empty($btn['reply_media_path'])) {
                    Storage::disk('public')->delete($btn['reply_media_path']);
                }
            }
        }

        $keyword->delete();
        return redirect()->route('ai-bot.keywords.index')->with('success', 'Keyword deleted.');
    }

    // ═══════════════════════════════════════
    // LOGS
    // ═══════════════════════════════════════

    public function logsIndex(Request $request)
    {
        $user   = auth()->user();
        $botIds = $this->accessibleBotIds($user);

        $query = AiBotLog::with(['aiBot', 'keyword'])
            ->whereIn('ai_bot_id', $botIds);

        if ($request->filled('action')) $query->where('action', $request->action);
        if ($request->filled('bot_id')) $query->where('ai_bot_id', $request->bot_id);
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('incoming_text', 'like', "%{$s}%")
                  ->orWhere('username', 'like', "%{$s}%")
                  ->orWhere('first_name', 'like', "%{$s}%")
                  ->orWhere('matched_keyword', 'like', "%{$s}%")
                  ->orWhere('reply_sent', 'like', "%{$s}%");
            });
        }

        $logs = $query->latest()->paginate(30);
        $bots = AiBot::whereIn('id', $botIds)->get();

        $stats = [
            'total'         => AiBotLog::whereIn('ai_bot_id', $botIds)->count(),
            'replies'       => AiBotLog::whereIn('ai_bot_id', $botIds)->where('action', 'replied')->count(),
            'ai_replies'    => AiBotLog::whereIn('ai_bot_id', $botIds)->where('action', 'ai_replied')->count(),
            'no_match'      => AiBotLog::whereIn('ai_bot_id', $botIds)->where('action', 'no_match')->count(),
            'button_clicks' => AiBotLog::whereIn('ai_bot_id', $botIds)->where('action', 'button_clicked')->count(),
            'errors'        => AiBotLog::whereIn('ai_bot_id', $botIds)->whereIn('action', ['error', 'ai_error'])->count(),
        ];

        return view('ai-bot.logs.index', compact('logs', 'bots', 'stats'));
    }

    public function logsDestroy(AiBotLog $log)
    {
        $log->delete();
        return back()->with('success', 'Log deleted.');
    }

    public function logsBulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);
        if (!empty($ids)) {
            AiBotLog::whereIn('id', $ids)->delete();
        }
        return back()->with('success', count($ids) . ' log(s) deleted.');
    }

    public function logsDeleteAll(Request $request)
    {
        $user   = auth()->user();
        $botIds = $this->accessibleBotIds($user);

        $botId = $request->input('bot_id');
        if ($botId) {
            $deleted = AiBotLog::where('ai_bot_id', $botId)->delete();
        } else {
            $deleted = AiBotLog::whereIn('ai_bot_id', $botIds)->delete();
        }

        return back()->with('success', "{$deleted} log(s) deleted.");
    }

    // ═══════════════════════════════════════
    // WEBHOOK ENDPOINT (public, no auth)
    // ═══════════════════════════════════════

    public function handleWebhook(string $webhook_token)
    {
        $bot = AiBot::where('webhook_token', $webhook_token)
            ->where('is_active', true)
            ->first();

        if (!$bot) {
            return response()->json(['ok' => false], 404);
        }

        $update = json_decode(file_get_contents('php://input'), true);

        if (!$update) {
            return response()->json(['ok' => true]);
        }

        Log::info('AiBot webhook received', [
            'bot_id'    => $bot->id,
            'bot_name'  => $bot->name,
            'update_id' => $update['update_id'] ?? null,
        ]);

        $this->service->processWebhook($update, $bot);

        return response()->json(['ok' => true]);
    }

    // ═══════════════════════════════════════
    // BUTTON MEDIA UPLOAD HELPER
    // ═══════════════════════════════════════

    protected function processButtonUploads(array $buttons, Request $request): array
    {
        foreach ($buttons as $i => &$btn) {
            $fileKey = "button_media_{$i}";

            if ($request->hasFile($fileKey)) {
                if (!empty($btn['reply_media_path'])) {
                    Storage::disk('public')->delete($btn['reply_media_path']);
                }

                $file = $request->file($fileKey);
                $btn['reply_media_path']          = $file->store('ai_bot_media/buttons', 'public');
                $btn['reply_media_original_name'] = $file->getClientOriginalName();
                $btn['reply_media_mime']           = $file->getMimeType();
                $btn['reply_media_size']           = $file->getSize();
            }

            if (isset($btn['remove_media']) && $btn['remove_media']) {
                if (!empty($btn['reply_media_path'])) {
                    Storage::disk('public')->delete($btn['reply_media_path']);
                }
                $btn['reply_media_path']          = null;
                $btn['reply_media_original_name'] = null;
                $btn['reply_media_mime']           = null;
                $btn['reply_media_size']           = null;
                unset($btn['remove_media']);
            }
        }
        unset($btn);

        return $buttons;
    }

    // ═══════════════════════════════════════
    // HELPERS
    // ═══════════════════════════════════════

    protected function accessibleBotIds($user): array
    {
        if ($user->isSuperAdmin()) {
            return AiBot::pluck('id')->toArray();
        }
        return AiBot::where('company_id', $user->company_id)->pluck('id')->toArray();
    }

    protected function authorizeBot(AiBot $bot): void
    {
        $user = auth()->user();
        if (!$user->isSuperAdmin() && $bot->company_id !== $user->company_id) {
            abort(403);
        }
    }

    protected function authorizeKeyword(AiBotKeyword $keyword): void
    {
        $user = auth()->user();
        if (!$user->isSuperAdmin() && $keyword->company_id !== $user->company_id) {
            abort(403);
        }
    }
}
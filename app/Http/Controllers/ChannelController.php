<?php

namespace App\Http\Controllers;

use App\Events\ChannelMemberUpdated;
use App\Events\NewAuditLog;
use App\Models\Channel;
use App\Models\ChannelAuditLog;
use App\Models\TelegramBot;
use App\Models\User;
use App\Services\ChannelService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ChannelController extends Controller
{
    public function __construct(protected ChannelService $channelService)
    {
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $botIds = $user->accessibleBotIds();

        $channels = Channel::with('bot.company')
            ->whereIn('bot_id', $botIds)
            ->latest()
            ->paginate(15);

        $stats = [
            'total' => Channel::whereIn('bot_id', $botIds)->count(),
            'active' => Channel::whereIn('bot_id', $botIds)->where('is_active', true)->count(),
            'inactive' => Channel::whereIn('bot_id', $botIds)->where('is_active', false)->count(),
            'total_members' => Channel::whereIn('bot_id', $botIds)->sum('member_count'),
        ];

        return view('channels.index', compact('channels', 'stats'));
    }

    public function create(Request $request)
    {
        $bots = TelegramBot::whereIn('id', $request->user()->accessibleBotIds())
            ->where('is_active', true)
            ->get();

        return view('channels.create', compact('bots'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bot_id' => 'required|exists:telegram_bots,id',
            'channel_id' => [
                'required',
                'string',
                'max:255',
                Rule::unique('channels')->where(fn ($q) => $q->where('bot_id', $request->input('bot_id'))),
            ],
            'channel_name' => 'required|string|max:255',
            'channel_username' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        abort_unless(in_array((int) $validated['bot_id'], $request->user()->accessibleBotIds(), true), 403);

        $bot = TelegramBot::findOrFail($validated['bot_id']);

        $memberCount = 0;
        $webhookConnected = false;

        try {
            $chatInfo = $this->channelService->fetchChannelInfo($bot->bot_token, $validated['channel_id']);
            $memberCount = $this->channelService->getMemberCount($bot->bot_token, $validated['channel_id']);

            $validated['channel_name'] = data_get($chatInfo, 'title', $validated['channel_name']);
            $validated['channel_username'] = data_get($chatInfo, 'username', ltrim((string) ($validated['channel_username'] ?? ''), '@')) ?: null;
            $validated['description'] = data_get($chatInfo, 'description', $validated['description'] ?? null);
            $webhookConnected = true;
        } catch (\Throwable $e) {
            // Channel still gets created; sync can be retried from UI.
            report($e);
        }

        $channel = Channel::create([
            ...$validated,
            'member_count' => $memberCount,
            'webhook_connected' => $webhookConnected,
            'is_active' => $request->boolean('is_active', true),
        ]);

        ChannelAuditLog::create([
            'channel_id' => $channel->id,
            'bot_id' => $channel->bot_id,
            'event_type' => 'channel_connected',
            'member_count_after' => $channel->member_count,
            'metadata' => ['source' => 'manual_create'],
            'occurred_at' => now(),
        ]);

        return redirect()->route('channels.index')->with('success', 'Channel created successfully.');
    }

    public function show(Request $request, Channel $channel)
    {
        $this->authorizeChannelAccess($request, $channel);

        $channel->load('bot.company');
        $recentLogs = $channel->auditLogs()->recent()->limit(20)->get();

        return view('channels.show', compact('channel', 'recentLogs'));
    }

    public function edit(Request $request, Channel $channel)
    {
        $this->authorizeChannelAccess($request, $channel);

        $bots = TelegramBot::whereIn('id', $request->user()->accessibleBotIds())
            ->where('is_active', true)
            ->get();

        return view('channels.edit', compact('channel', 'bots'));
    }

    public function update(Request $request, Channel $channel)
    {
        $this->authorizeChannelAccess($request, $channel);

        $validated = $request->validate([
            'bot_id' => 'required|exists:telegram_bots,id',
            'channel_id' => [
                'required',
                'string',
                'max:255',
                Rule::unique('channels')
                    ->where(fn ($q) => $q->where('bot_id', $request->input('bot_id')))
                    ->ignore($channel->id),
            ],
            'channel_name' => 'required|string|max:255',
            'channel_username' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        abort_unless(in_array((int) $validated['bot_id'], $request->user()->accessibleBotIds(), true), 403);

        $channel->update([
            ...$validated,
            'channel_username' => $validated['channel_username'] ? ltrim($validated['channel_username'], '@') : null,
            'is_active' => $request->boolean('is_active', false),
        ]);

        return redirect()->route('channels.show', $channel)->with('success', 'Channel updated successfully.');
    }

    public function destroy(Request $request, Channel $channel)
    {
        $this->authorizeChannelAccess($request, $channel);

        $channel->update([
            'is_active' => false,
            'webhook_connected' => false,
        ]);

        ChannelAuditLog::create([
            'channel_id' => $channel->id,
            'bot_id' => $channel->bot_id,
            'event_type' => 'channel_disconnected',
            'metadata' => ['source' => 'manual_deactivate'],
            'occurred_at' => now(),
        ]);

        return redirect()->route('channels.index')->with('success', 'Channel deactivated successfully.');
    }

    public function toggleActive(Request $request, Channel $channel)
    {
        $this->authorizeChannelAccess($request, $channel);

        $channel->update(['is_active' => !$channel->is_active]);

        ChannelAuditLog::create([
            'channel_id' => $channel->id,
            'bot_id' => $channel->bot_id,
            'event_type' => $channel->is_active ? 'channel_connected' : 'channel_disconnected',
            'metadata' => ['source' => 'toggle_action'],
            'occurred_at' => now(),
        ]);

        return back()->with('success', 'Channel status updated.');
    }

    public function syncMemberCount(Request $request, Channel $channel)
    {
        $this->authorizeChannelAccess($request, $channel);

        try {
            $before = (int) $channel->member_count;
            $after = $this->channelService->getMemberCount($channel->bot->bot_token, $channel->channel_id);

            $channel->update([
                'member_count' => $after,
                'webhook_connected' => true,
            ]);

            ChannelAuditLog::create([
                'channel_id' => $channel->id,
                'bot_id' => $channel->bot_id,
                'event_type' => 'member_count_updated',
                'member_count_before' => $before,
                'member_count_after' => $after,
                'metadata' => ['source' => 'manual_sync'],
                'occurred_at' => now(),
            ]);

            foreach ($this->recipientUserIdsForCompany((int) $channel->bot->company_id) as $recipientUserId) {
                event(new ChannelMemberUpdated(
                    userId: $recipientUserId,
                    channel_id: (int) $channel->id,
                    channel_name: (string) $channel->channel_name,
                    member_count: (int) $after,
                    change_type: 'sync',
                ));

                event(new NewAuditLog(
                    userId: $recipientUserId,
                    type: 'channel',
                    description: 'Member count synced for channel ' . $channel->channel_name . ' (' . $before . ' -> ' . $after . ')',
                    created_at: now()->toDateTimeString(),
                ));
            }

            return back()->with('success', 'Member count synced successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['error' => 'Failed to sync member count: ' . $e->getMessage()]);
        }
    }

    protected function authorizeChannelAccess(Request $request, Channel $channel): void
    {
        abort_unless(in_array($channel->bot_id, $request->user()->accessibleBotIds(), true), 403);
    }

    protected function recipientUserIdsForCompany(int $companyId): array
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

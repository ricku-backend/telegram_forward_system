<?php

namespace App\Http\Controllers;

use App\Models\ScheduledForward;
use App\Models\TelegramBot;
use App\Models\TelegramGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ScheduledForwardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $botIds = $user->accessibleBotIds();

        $scheduled = ScheduledForward::with('telegramBot')
            ->whereIn('telegram_bot_id', $botIds)
            ->when($request->filled('status'), function ($q) use ($request) {
                if ($request->status === 'pending') {
                    $q->where('is_sent', false)->where('scheduled_at', '>', now());
                } elseif ($request->status === 'sent') {
                    $q->where('is_sent', true);
                } elseif ($request->status === 'overdue') {
                    $q->where('is_sent', false)->where('scheduled_at', '<=', now());
                }
            })
            ->when($request->filled('bot_id'), function ($q) use ($request) {
                $q->where('telegram_bot_id', $request->bot_id);
            })
            ->when($request->filled('type'), function ($q) use ($request) {
                $q->where('message_type', $request->type);
            })
            ->latest('scheduled_at')
            ->paginate(15);

        $bots = TelegramBot::whereIn('id', $botIds)->where('is_active', true)->get();

        return view('scheduled.index', compact('scheduled', 'bots'));
    }

    public function create()
    {
        $bots = $this->getUserBots();
        return view('scheduled.create', compact('bots'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'telegram_bot_id' => 'required|exists:telegram_bots,id',
            'message_content' => 'nullable|string|max:4096',
            'message_type' => 'required|in:text,photo,video,document,audio,animation',
            'media_file' => 'nullable|file|max:51200', // 50MB max
            'target_group_ids' => 'nullable|array',
            'target_group_ids.*' => 'exists:telegram_groups,id',
            'target_channel_ids' => 'nullable|array',
            'target_channel_ids.*' => 'exists:channels,id',
            'scheduled_at' => 'required|date|after:now',
        ]);

        $groupIds = $validated['target_group_ids'] ?? [];
        $channelIds = $validated['target_channel_ids'] ?? [];
        if (empty($groupIds) && empty($channelIds)) {
            return back()->withErrors(['target_group_ids' => 'Select at least one target group or channel.'])->withInput();
        }

        // For text messages, content is required
        if ($validated['message_type'] === 'text' && empty($validated['message_content'])) {
            return back()->withErrors(['message_content' => 'Message content is required for text messages.'])->withInput();
        }

        // For media messages, file is required
        if ($validated['message_type'] !== 'text' && !$request->hasFile('media_file')) {
            return back()->withErrors(['media_file' => 'Please upload a file for media messages.'])->withInput();
        }

        $data = [
            'telegram_bot_id' => $validated['telegram_bot_id'],
            'keyword' => '/schedule',
            'message_content' => $validated['message_content'] ?? '',
            'message_type' => $validated['message_type'],
            'target_group_ids' => array_values($groupIds),
            'target_channel_ids' => array_values($channelIds),
            'created_by_user_id' => auth()->id(),
            'created_by_username' => auth()->user()->name,
            'scheduled_at' => $validated['scheduled_at'],
        ];

        // Handle media upload — store locally, we'll send via Telegram when the scheduled time arrives
        if ($request->hasFile('media_file')) {
            $file = $request->file('media_file');
            $path = $file->store('scheduled_media', 'public');

            $data['media_local_path'] = $path;
            $data['media_mime_type'] = $file->getMimeType();
            $data['media_file_name'] = $file->getClientOriginalName();
            $data['media_file_size'] = $file->getSize();
        }

        ScheduledForward::create($data);

        return redirect()->route('scheduled.index')
            ->with('success', 'Message scheduled successfully.');
    }

    public function show(ScheduledForward $scheduled)
    {
        $user = auth()->user();
        if (!in_array($scheduled->telegram_bot_id, $user->accessibleBotIds())) {
            abort(403);
        }

        $scheduled->load('telegramBot');
        return view('scheduled.show', compact('scheduled'));
    }

    public function edit(ScheduledForward $scheduled)
    {
        $user = auth()->user();
        if (!in_array($scheduled->telegram_bot_id, $user->accessibleBotIds())) {
            abort(403);
        }

        if ($scheduled->is_sent) {
            return back()->with('error', 'Cannot edit sent messages.');
        }

        $bots = $this->getUserBots();

        return view('scheduled.edit', compact('scheduled', 'bots'));
    }

    public function update(Request $request, ScheduledForward $scheduled)
    {
        $user = auth()->user();
        if (!in_array($scheduled->telegram_bot_id, $user->accessibleBotIds())) {
            abort(403);
        }

        if ($scheduled->is_sent) {
            return back()->with('error', 'Cannot edit sent messages.');
        }

        $validated = $request->validate([
            'telegram_bot_id' => 'required|exists:telegram_bots,id',
            'message_content' => 'nullable|string|max:4096',
            'message_type' => 'required|in:text,photo,video,document,audio,animation',
            'media_file' => 'nullable|file|max:51200',
            'target_group_ids' => 'nullable|array',
            'target_group_ids.*' => 'exists:telegram_groups,id',
            'target_channel_ids' => 'nullable|array',
            'target_channel_ids.*' => 'exists:channels,id',
            'scheduled_at' => 'required|date|after:now',
        ]);

        $groupIds = $validated['target_group_ids'] ?? [];
        $channelIds = $validated['target_channel_ids'] ?? [];
        if (empty($groupIds) && empty($channelIds)) {
            return back()->withErrors(['target_group_ids' => 'Select at least one target group or channel.'])->withInput();
        }

        if ($validated['message_type'] === 'text' && empty($validated['message_content'])) {
            return back()->withErrors(['message_content' => 'Message content is required for text messages.'])->withInput();
        }

        $data = [
            'telegram_bot_id' => $validated['telegram_bot_id'],
            'message_content' => $validated['message_content'] ?? '',
            'message_type' => $validated['message_type'],
            'target_group_ids' => array_values($groupIds),
            'target_channel_ids' => array_values($channelIds),
            'scheduled_at' => $validated['scheduled_at'],
        ];

        // Handle new media file upload
        if ($request->hasFile('media_file')) {
            // Delete old file
            if ($scheduled->media_local_path && Storage::disk('public')->exists($scheduled->media_local_path)) {
                Storage::disk('public')->delete($scheduled->media_local_path);
            }

            $file = $request->file('media_file');
            $path = $file->store('scheduled_media', 'public');

            $data['media_local_path'] = $path;
            $data['media_mime_type'] = $file->getMimeType();
            $data['media_file_name'] = $file->getClientOriginalName();
            $data['media_file_size'] = $file->getSize();
            $data['media_file_id'] = null; // Clear old Telegram file_id
        }

        // If changing from media to text, clear media
        if ($validated['message_type'] === 'text' && $scheduled->message_type !== 'text') {
            if ($scheduled->media_local_path && Storage::disk('public')->exists($scheduled->media_local_path)) {
                Storage::disk('public')->delete($scheduled->media_local_path);
            }
            $data['media_local_path'] = null;
            $data['media_file_id'] = null;
            $data['media_mime_type'] = null;
            $data['media_file_name'] = null;
            $data['media_file_size'] = null;
        }

        $scheduled->update($data);

        return redirect()->route('scheduled.index')
            ->with('success', 'Scheduled message updated successfully.');
    }

    public function destroy(ScheduledForward $scheduled)
    {
        $user = auth()->user();
        if (!in_array($scheduled->telegram_bot_id, $user->accessibleBotIds())) {
            abort(403);
        }

        // Clean up local media file
        if ($scheduled->media_local_path && Storage::disk('public')->exists($scheduled->media_local_path)) {
            Storage::disk('public')->delete($scheduled->media_local_path);
        }

        $scheduled->delete();

        return redirect()->route('scheduled.index')
            ->with('success', 'Scheduled message deleted successfully.');
    }

    protected function getUserBots()
    {
        $user = auth()->user();
        return TelegramBot::with('company')
            ->whereIn('id', $user->accessibleBotIds())
            ->where('is_active', true)
            ->get();
    }
}
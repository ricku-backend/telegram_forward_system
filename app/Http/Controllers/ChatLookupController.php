<?php

namespace App\Http\Controllers;

use App\Models\TelegramBot;
use App\Models\TelegramDetectedChat;
use App\Models\TelegramGroup;
use Illuminate\Http\Request;

class ChatLookupController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $botIds = $user->accessibleBotIds();

        $selectedBotId = $request->get('bot_id');

        $bots = TelegramBot::whereIn('id', $botIds)
            ->where('is_active', true)
            ->get();

        $query = TelegramDetectedChat::with('telegramBot')
            ->whereIn('telegram_bot_id', $botIds);

        if ($selectedBotId) {
            $query->where('telegram_bot_id', $selectedBotId);
        }

        if ($request->filled('type')) {
            $query->where('chat_type', $request->type);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('chat_title', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('first_name', 'like', "%{$search}%")
                  ->orWhere('chat_id', 'like', "%{$search}%");
            });
        }

        $chats = $query->latest('last_seen_at')->paginate(20);

        $stats = [
            'total' => TelegramDetectedChat::whereIn('telegram_bot_id', $botIds)->count(),
            'groups' => TelegramDetectedChat::whereIn('telegram_bot_id', $botIds)->whereIn('chat_type', ['group', 'supergroup'])->count(),
            'users' => TelegramDetectedChat::whereIn('telegram_bot_id', $botIds)->where('chat_type', 'private')->count(),
            'forums' => TelegramDetectedChat::whereIn('telegram_bot_id', $botIds)->where('is_forum', true)->count(),
        ];

        return view('chat-lookup.index', compact('chats', 'bots', 'stats', 'selectedBotId'));
    }

    /**
     * Quick-add a detected chat as a TelegramGroup.
     */
    public function addAsGroup(Request $request, TelegramDetectedChat $chat)
    {
        $validated = $request->validate([
            'group_name' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'message_thread_id' => 'nullable|string',
            'topic_name' => 'nullable|string|max:255',
        ]);

        $threadId = $validated['message_thread_id'] ?? null;
        $topicName = $validated['topic_name'] ?? null;

        // Use provided name, or fall back to detected chat title, or generate one
        $groupName = $validated['group_name'];
        if (empty($groupName)) {
            $groupName = $chat->chat_title ?? $chat->first_name ?? $chat->username ?? 'Group ' . $chat->chat_id;
        }

        // If adding a topic, append topic name
        $finalName = $threadId && $topicName ? "{$groupName} → {$topicName}" : $groupName;

        // Check if already exists
        $existing = TelegramGroup::where('telegram_bot_id', $chat->telegram_bot_id)
            ->where('group_chat_id', $chat->chat_id)
            ->where('message_thread_id', $threadId)
            ->first();

        if ($existing) {
            return back()->with('warning', "This " . ($threadId ? 'topic' : 'group') . " is already added as: {$existing->group_name}");
        }

        TelegramGroup::create([
            'telegram_bot_id' => $chat->telegram_bot_id,
            'group_name' => $finalName,
            'group_chat_id' => $chat->chat_id,
            'message_thread_id' => $threadId,
            'topic_name' => $topicName,
            'is_forum' => $chat->is_forum,
            'group_type' => $chat->chat_type,
            'department' => $validated['department'] ?? null,
            'is_active' => true,
            'auto_detected' => true,
        ]);

        return back()->with('success', ($threadId ? "Topic \"{$topicName}\"" : "Group \"{$finalName}\"") . " added successfully!");
    }

    /**
     * Refresh chat info from Telegram API.
     */
    public function refreshChat(TelegramDetectedChat $chat)
    {
        try {
            $bot = $chat->telegramBot;
            $telegram = new \Telegram\Bot\Api($bot->bot_token);

            $chatInfo = $telegram->getChat(['chat_id' => $chat->chat_id]);

            $chat->update([
                'chat_title' => $chatInfo->getTitle() ?? $chat->chat_title,
                'username' => $chatInfo->getUsername() ?? $chat->username,
                'first_name' => $chatInfo->getFirstName() ?? $chat->first_name,
                'last_name' => $chatInfo->getLastName() ?? $chat->last_name,
                'is_forum' => $chatInfo->get('is_forum') ?? false,
                'last_seen_at' => now(),
            ]);

            return back()->with('success', "Chat info refreshed for: {$chat->display_name}");
        } catch (\Exception $e) {
            return back()->with('error', "Failed to refresh: " . $e->getMessage());
        }
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\ForwardKeyword;
use App\Models\TelegramBot;
use App\Models\TelegramGroup;
use App\Services\TelegramBotService;
use Illuminate\Http\Request;

class ForwardKeywordController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $keywords = ForwardKeyword::with('telegramBot.company')
            ->whereIn('telegram_bot_id', $user->accessibleBotIds())
            ->latest()
            ->paginate(15);

        return view('keywords.index', compact('keywords'));
    }

    public function create()
    {
        $bots = $this->getUserBots();
        return view('keywords.create', compact('bots'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'telegram_bot_id' => 'required|exists:telegram_bots,id',
            'keyword' => 'required|string|max:255',
            'target_group_ids' => 'required|array',
            'target_group_ids.*' => 'exists:telegram_groups,id',
            'is_active' => 'boolean',
        ]);

        $validated['keyword'] = '/' . ltrim(ltrim($validated['keyword'], '/'), '#');

        ForwardKeyword::create($validated);

        $bot = TelegramBot::find($validated['telegram_bot_id']);
        if ($bot) {
            try { (new TelegramBotService())->setBotCommands($bot); } catch (\Exception $e) {}
        }

        return redirect()->route('keywords.index')
            ->with('success', 'Keyword created successfully.');
    }

    public function edit(ForwardKeyword $keyword)
    {
        $bots = $this->getUserBots();
        $groups = TelegramGroup::where('telegram_bot_id', $keyword->telegram_bot_id)
            ->where('is_active', true)
            ->get();

        return view('keywords.edit', compact('keyword', 'bots', 'groups'));
    }

    public function update(Request $request, ForwardKeyword $keyword)
    {
        $validated = $request->validate([
            'telegram_bot_id' => 'required|exists:telegram_bots,id',
            'keyword' => 'required|string|max:255',
            'target_group_ids' => 'required|array',
            'target_group_ids.*' => 'exists:telegram_groups,id',
            'is_active' => 'boolean',
        ]);

        $validated['keyword'] = '/' . ltrim(ltrim($validated['keyword'], '/'), '#');

        $keyword->update($validated);

        try { (new TelegramBotService())->setBotCommands($keyword->telegramBot); } catch (\Exception $e) {}

        return redirect()->route('keywords.index')
            ->with('success', 'Keyword updated successfully.');
    }

    public function destroy(ForwardKeyword $keyword)
    {
        $bot = $keyword->telegramBot;
        $keyword->delete();
        try { (new TelegramBotService())->setBotCommands($bot); } catch (\Exception $e) {}

        return redirect()->route('keywords.index')
            ->with('success', 'Keyword deleted successfully.');
    }

    /**
     * Get groups and topics for a bot (JSON API).
     * Returns groups sorted so topics appear directly after their parent group.
     */
    public function getGroups(Request $request)
    {
        $botId = $request->get('bot_id');
        $search = $request->get('search');

        $query = TelegramGroup::where('telegram_bot_id', $botId)
            ->where('is_active', true);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('group_name', 'like', "%{$search}%")
                  ->orWhere('topic_name', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%")
                  ->orWhere('group_chat_id', 'like', "%{$search}%");
            });
        }

        $allGroups = $query->get();

        // Separate main groups (no thread_id) and topics (has thread_id)
        $mainGroups = $allGroups->whereNull('message_thread_id')->sortBy('group_name')->values();
        $topicGroups = $allGroups->whereNotNull('message_thread_id')->sortBy('topic_name')->values();

        // Build ordered list: main group followed by its topics
        $ordered = collect();

        foreach ($mainGroups as $main) {
            $ordered->push($main);

            // Find topics that belong to this parent group (same group_chat_id)
            $children = $topicGroups->where('group_chat_id', $main->group_chat_id);
            foreach ($children as $child) {
                $ordered->push($child);
            }
        }

        // Add any orphan topics whose parent group is not in the list
        // (e.g., parent group is inactive but topic is active)
        $addedChatIds = $mainGroups->pluck('group_chat_id')->unique();
        $orphanTopics = $topicGroups->whereNotIn('group_chat_id', $addedChatIds);
        foreach ($orphanTopics as $orphan) {
            $ordered->push($orphan);
        }

        $result = $ordered->map(function ($group) {
            return [
                'id' => $group->id,
                'group_name' => $group->group_name,
                'group_chat_id' => $group->group_chat_id,
                'department' => $group->department,
                'message_thread_id' => $group->message_thread_id,
                'topic_name' => $group->topic_name,
                'is_forum' => $group->is_forum,
                'is_topic' => !empty($group->message_thread_id),
                'parent_chat_id' => $group->group_chat_id, // all items share this for grouping
            ];
        });

        return response()->json($result->values());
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
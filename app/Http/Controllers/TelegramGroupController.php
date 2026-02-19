<?php

namespace App\Http\Controllers;

use App\Models\TelegramGroup;
use App\Models\TelegramBot;
use Illuminate\Http\Request;

class TelegramGroupController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $groups = TelegramGroup::with('telegramBot.company')
            ->whereIn('telegram_bot_id', $user->accessibleBotIds())
            ->when($user->isUser(), fn($q) => $q->whereIn('id', $user->accessibleGroupIds()))
            ->latest()
            ->paginate(15);

        return view('groups.index', compact('groups'));
    }

    public function create()
    {
        $bots = $this->getUserBots();
        return view('groups.create', compact('bots'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'telegram_bot_id' => 'required|exists:telegram_bots,id',
            'group_name' => 'required|string|max:255',
            'group_chat_id' => 'required|string',
            'message_thread_id' => 'nullable|string',
            'topic_name' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        // If topic name provided, append to group name
        if (!empty($validated['message_thread_id']) && !empty($validated['topic_name'])) {
            $validated['is_forum'] = true;
        }

        TelegramGroup::create($validated);

        return redirect()->route('groups.index')
            ->with('success', 'Group added successfully.');
    }

    public function edit(TelegramGroup $group)
    {
        $bots = $this->getUserBots();
        return view('groups.edit', compact('group', 'bots'));
    }

    public function update(Request $request, TelegramGroup $group)
    {
        $validated = $request->validate([
            'telegram_bot_id' => 'required|exists:telegram_bots,id',
            'group_name' => 'required|string|max:255',
            'group_chat_id' => 'required|string',
            'message_thread_id' => 'nullable|string',
            'topic_name' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        if (!empty($validated['message_thread_id'])) {
            $validated['is_forum'] = true;
        }

        $group->update($validated);

        return redirect()->route('groups.index')
            ->with('success', 'Group updated successfully.');
    }

    public function destroy(TelegramGroup $group)
    {
        $group->delete();

        return redirect()->route('groups.index')
            ->with('success', 'Group deleted successfully.');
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
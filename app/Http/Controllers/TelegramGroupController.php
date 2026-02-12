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
            ->whereHas('telegramBot', function($q) use ($user) {
                if (!$user->isSuperAdmin()) {
                    $q->where('company_id', $user->company_id);
                }
            })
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
            'department' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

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
            'department' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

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
            ->when(!$user->isSuperAdmin(), fn($q) => $q->where('company_id', $user->company_id))
            ->where('is_active', true)
            ->get();
    }
}

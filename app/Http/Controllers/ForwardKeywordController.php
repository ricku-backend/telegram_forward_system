<?php

namespace App\Http\Controllers;

use App\Models\ForwardKeyword;
use App\Models\TelegramBot;
use App\Models\TelegramGroup;
use Illuminate\Http\Request;

class ForwardKeywordController extends Controller
{
   

    public function index(Request $request)
    {
        $user = $request->user();
        
        $keywords = ForwardKeyword::with('telegramBot.company')
            ->whereHas('telegramBot', function($q) use ($user) {
                if (!$user->isSuperAdmin()) {
                    $q->where('company_id', $user->company_id);
                }
            })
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

        ForwardKeyword::create($validated);

        return redirect()->route('keywords.index')
            ->with('success', 'Keyword created successfully.');
    }

    public function edit(ForwardKeyword $keyword)
    {
        $bots = $this->getUserBots();
        $groups = TelegramGroup::where('telegram_bot_id', $keyword->telegram_bot_id)->get();
        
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

        $keyword->update($validated);

        return redirect()->route('keywords.index')
            ->with('success', 'Keyword updated successfully.');
    }

    public function destroy(ForwardKeyword $keyword)
    {
        $keyword->delete();

        return redirect()->route('keywords.index')
            ->with('success', 'Keyword deleted successfully.');
    }

    public function getGroups(Request $request)
    {
        $botId = $request->get('bot_id');
        $groups = TelegramGroup::where('telegram_bot_id', $botId)
            ->where('is_active', true)
            ->get();

        return response()->json($groups);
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

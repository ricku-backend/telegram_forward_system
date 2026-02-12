<?php

namespace App\Http\Controllers;

use App\Models\ScheduledForward;
use App\Models\TelegramBot;
use App\Models\TelegramGroup;
use Illuminate\Http\Request;

class ScheduledForwardController extends Controller
{
    

    public function index(Request $request)
    {
        $user = $request->user();
        
        $scheduled = ScheduledForward::with('telegramBot')
            ->whereHas('telegramBot', function($q) use ($user) {
                if (!$user->isSuperAdmin()) {
                    $q->where('company_id', $user->company_id);
                }
            })
            ->when($request->filled('status'), function($q) use ($request) {
                if ($request->status === 'pending') {
                    $q->where('is_sent', false)->where('scheduled_at', '>', now());
                } elseif ($request->status === 'sent') {
                    $q->where('is_sent', true);
                } elseif ($request->status === 'failed') {
                    $q->where('is_sent', false)->where('scheduled_at', '<=', now());
                }
            })
            ->latest('scheduled_at')
            ->paginate(15);

        return view('scheduled.index', compact('scheduled'));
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
            'message_content' => 'required|string',
            'target_group_ids' => 'required|array',
            'target_group_ids.*' => 'exists:telegram_groups,id',
            'scheduled_at' => 'required|date|after:now',
        ]);

        $validated['keyword'] = '#schedule';
        $validated['created_by_username'] = auth()->user()->name;

        ScheduledForward::create($validated);

        return redirect()->route('scheduled.index')
            ->with('success', 'Scheduled message created successfully.');
    }

    public function show(ScheduledForward $scheduled)
    {
        $scheduled->load('telegramBot');
        return view('scheduled.show', compact('scheduled'));
    }

    public function edit(ScheduledForward $scheduled)
    {
        if ($scheduled->is_sent) {
            return back()->with('error', 'Cannot edit sent messages.');
        }

        $bots = $this->getUserBots();
        $groups = TelegramGroup::where('telegram_bot_id', $scheduled->telegram_bot_id)->get();
        
        return view('scheduled.edit', compact('scheduled', 'bots', 'groups'));
    }

    public function update(Request $request, ScheduledForward $scheduled)
    {
        if ($scheduled->is_sent) {
            return back()->with('error', 'Cannot edit sent messages.');
        }

        $validated = $request->validate([
            'telegram_bot_id' => 'required|exists:telegram_bots,id',
            'message_content' => 'required|string',
            'target_group_ids' => 'required|array',
            'target_group_ids.*' => 'exists:telegram_groups,id',
            'scheduled_at' => 'required|date|after:now',
        ]);

        $scheduled->update($validated);

        return redirect()->route('scheduled.index')
            ->with('success', 'Scheduled message updated successfully.');
    }

    public function destroy(ScheduledForward $scheduled)
    {
        if ($scheduled->is_sent) {
            return back()->with('error', 'Cannot delete sent messages.');
        }

        $scheduled->delete();

        return redirect()->route('scheduled.index')
            ->with('success', 'Scheduled message deleted successfully.');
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

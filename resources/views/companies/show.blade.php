@extends('layouts.app')

@section('title', 'Company Details')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    {{-- Back Link --}}
    <div class="mb-2">
        <a href="{{ route('companies.index') }}" class="inline-flex items-center text-sm font-semibold text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-200 transition-colors duration-200">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Companies
        </a>
    </div>

    {{-- Main Container --}}
    <div class="bg-white/60 dark:bg-gray-800/40 backdrop-blur-xl border border-white/60 dark:border-gray-700/50 shadow-xl shadow-gray-200/20 dark:shadow-black/20 rounded-3xl overflow-hidden">
        
        {{-- Header --}}
        <div class="px-8 py-6 border-b border-gray-100/50 dark:border-gray-700/50 bg-white/40 dark:bg-gray-900/40 backdrop-blur-md flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
            <div>
                <h3 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-blue-500 dark:from-purple-400 dark:to-blue-300 tracking-tight">
                    {{ $company->name }}
                </h3>
                <p class="mt-1.5 text-sm font-medium text-gray-500 dark:text-gray-400 font-mono">{{ $company->slug }}</p>
            </div>
            <div>
                @if($company->is_active)
                <span class="inline-flex items-center px-4 py-1.5 rounded-xl text-xs font-bold shadow-sm backdrop-blur-sm bg-emerald-100/80 text-emerald-700 border border-emerald-200 dark:bg-emerald-500/20 dark:text-emerald-400 dark:border-emerald-500/30">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-2 animate-pulse"></span>
                    Active
                </span>
                @else
                <span class="inline-flex items-center px-4 py-1.5 rounded-xl text-xs font-bold shadow-sm backdrop-blur-sm bg-gray-100/80 text-gray-700 border border-gray-200 dark:bg-gray-500/20 dark:text-gray-400 dark:border-gray-500/30">
                    <span class="w-1.5 h-1.5 rounded-full bg-gray-400 mr-2"></span>
                    Inactive
                </span>
                @endif
            </div>
        </div>

        <div class="p-8 space-y-10">
            {{-- Stats Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="bg-white/50 dark:bg-gray-900/50 backdrop-blur-sm rounded-2xl border border-gray-100 dark:border-gray-700/50 p-6 shadow-sm transform hover:-translate-y-1 transition-all duration-300">
                    <div class="text-4xl font-black text-gray-800 dark:text-gray-100">{{ $company->users->count() }}</div>
                    <div class="text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 mt-2">Users</div>
                </div>
                <div class="bg-white/50 dark:bg-gray-900/50 backdrop-blur-sm rounded-2xl border border-gray-100 dark:border-gray-700/50 p-6 shadow-sm transform hover:-translate-y-1 transition-all duration-300">
                    <div class="text-4xl font-black text-indigo-500 dark:text-indigo-400">{{ $company->telegramBots->count() }}</div>
                    <div class="text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 mt-2">Bots</div>
                </div>
                <div class="bg-white/50 dark:bg-gray-900/50 backdrop-blur-sm rounded-2xl border border-gray-100 dark:border-gray-700/50 p-6 shadow-sm transform hover:-translate-y-1 transition-all duration-300">
                    <div class="text-4xl font-black text-purple-500 dark:text-purple-400">{{ $company->telegramBots->sum(fn($bot) => $bot->groups->count()) }}</div>
                    <div class="text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 mt-2">Total Groups</div>
                </div>
            </div>

            {{-- Users Section --}}
            <div>
                <h4 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-4 flex items-center">
                    👥 Users 
                    <span class="ml-2 px-2.5 py-0.5 rounded-lg bg-gray-100 dark:bg-gray-800 text-sm text-gray-600 dark:text-gray-400">{{ $company->users->count() }}</span>
                </h4>
                
                @if($company->users->count() > 0)
                <div class="bg-white/40 dark:bg-gray-900/40 border border-gray-100/50 dark:border-gray-700/50 rounded-2xl divide-y divide-gray-100/50 dark:divide-gray-700/50 shadow-inner overflow-hidden">
                    @foreach($company->users as $user)
                    <div class="px-5 py-4 flex flex-col sm:flex-row justify-between sm:items-center gap-3 hover:bg-white/50 dark:hover:bg-gray-800/50 transition-colors">
                        <div>
                            <div class="text-sm font-bold text-gray-900 dark:text-white">{{ $user->name }}</div>
                            <div class="text-xs font-medium text-gray-500 dark:text-gray-400 mt-0.5">{{ $user->email }}</div>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 rounded-xl text-[11px] font-bold shadow-sm backdrop-blur-sm bg-blue-100/80 text-blue-700 border border-blue-200 dark:bg-blue-500/20 dark:text-blue-400 dark:border-blue-500/30 self-start sm:self-auto">
                            {{ $user->role }}
                        </span>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="bg-white/40 dark:bg-gray-900/40 border border-dashed border-gray-200 dark:border-gray-700 rounded-2xl p-8 text-center">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">No users configured yet.</p>
                </div>
                @endif
            </div>

            {{-- Bots Section --}}
            <div>
                <h4 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-4 flex items-center">
                    🤖 Telegram Bots
                    <span class="ml-2 px-2.5 py-0.5 rounded-lg bg-gray-100 dark:bg-gray-800 text-sm text-gray-600 dark:text-gray-400">{{ $company->telegramBots->count() }}</span>
                </h4>
                
                @if($company->telegramBots->count() > 0)
                <div class="bg-white/40 dark:bg-gray-900/40 border border-gray-100/50 dark:border-gray-700/50 rounded-2xl divide-y divide-gray-100/50 dark:divide-gray-700/50 shadow-inner overflow-hidden">
                    @foreach($company->telegramBots as $bot)
                    <div class="px-5 py-4 flex flex-col sm:flex-row justify-between sm:items-center gap-3 hover:bg-white/50 dark:hover:bg-gray-800/50 transition-colors">
                        <div>
                            <div class="text-sm font-bold text-gray-900 dark:text-white">{{ $bot->name }}</div>
                            <div class="text-xs font-medium text-purple-500 dark:text-purple-400 mt-0.5">
                                @if($bot->bot_username) {{ '@' . $bot->bot_username }} @endif
                            </div>
                        </div>
                        <div class="flex items-center space-x-3 self-start sm:self-auto">
                            <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 bg-gray-100 dark:bg-gray-800 px-2.5 py-1 rounded-lg">
                                {{ $bot->groups->count() }} groups
                            </span>
                            @if($bot->is_active)
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-bold bg-emerald-100/80 text-emerald-700 border border-emerald-200 dark:bg-emerald-500/20 dark:text-emerald-400 dark:border-emerald-500/30 shadow-sm backdrop-blur-sm">
                                Active
                            </span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="bg-white/40 dark:bg-gray-900/40 border border-dashed border-gray-200 dark:border-gray-700 rounded-2xl p-8 text-center">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">No bots configured yet.</p>
                </div>
                @endif
            </div>
        </div>

        {{-- Footer Actions --}}
        <div class="px-8 py-5 bg-white/30 dark:bg-gray-900/30 border-t border-gray-100/50 dark:border-gray-700/50 backdrop-blur-md flex justify-end">
            <a href="{{ route('companies.edit', $company) }}" class="px-6 py-2.5 text-sm font-bold text-gray-700 dark:text-gray-200 bg-white/50 dark:bg-gray-800/50 border border-gray-200/50 dark:border-gray-600/50 hover:bg-white dark:hover:bg-gray-700 rounded-2xl shadow-sm backdrop-blur-md transition-all duration-300">
                Edit Company
            </a>
        </div>
    </div>
</div>
@endsection
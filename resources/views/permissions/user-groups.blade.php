@extends('layouts.app')

@section('title', 'User Group Access')

@section('content')
<div class="space-y-8 min-w-0 max-w-5xl">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl sm:text-3xl font-bold bg-gradient-to-r from-blue-600 via-blue-700 to-cyan-600 dark:from-blue-400 dark:via-blue-500 dark:to-cyan-400 bg-clip-text text-transparent">
                User Group Access
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Assign Telegram groups to users. Users only see data from their assigned groups.</p>
        </div>
        <a href="{{ route('permissions.index') }}"
           class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700/50 ring-1 ring-gray-200 dark:ring-gray-700 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Permissions
        </a>
    </div>

    @if($users->isEmpty())
        <div class="glass-card p-12 text-center">
            <svg class="w-12 h-12 text-gray-300 dark:text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            <p class="text-gray-500 dark:text-gray-400">No users with "user" role found.</p>
        </div>
    @else
        @foreach($users as $targetUser)
        <section class="glass-card overflow-hidden">
            <div class="border-b border-blue-100/50 dark:border-blue-900/30 bg-gradient-to-r from-gray-50/50 to-slate-50/30 dark:from-gray-900/20 dark:to-slate-900/10 px-6 sm:px-8 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 via-blue-600 to-cyan-500 text-white font-semibold text-sm shadow-lg shadow-blue-500/30">
                            {{ substr($targetUser->name, 0, 1) }}
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 dark:text-white">{{ $targetUser->name }}</h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $targetUser->email }} • {{ $targetUser->company->name ?? 'No Company' }}</p>
                        </div>
                    </div>
                    <span class="text-xs font-medium px-2.5 py-1 rounded-full bg-blue-100 dark:bg-blue-500/15 text-blue-700 dark:text-blue-400">
                        {{ $targetUser->telegramGroups->count() }} groups
                    </span>
                </div>
            </div>
            <div class="p-6 sm:p-8">
                <form method="POST" action="{{ route('permissions.update-user-groups', $targetUser) }}">
                    @csrf
                    @method('PATCH')

                    @if($groups->isEmpty())
                        <p class="text-sm text-gray-500 dark:text-gray-400">No active groups available.</p>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                            @foreach($groups as $group)
                            <label class="flex items-center p-3 rounded-xl cursor-pointer group
                                          hover:bg-blue-50/50 dark:hover:bg-blue-900/20
                                          ring-1 ring-gray-200/60 dark:ring-gray-700/40
                                          transition-colors">
                                <input type="checkbox"
                                       name="group_ids[]"
                                       value="{{ $group->id }}"
                                       {{ $targetUser->telegramGroups->contains($group->id) ? 'checked' : '' }}
                                       class="w-4 h-4 rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500 bg-white/50 dark:bg-gray-800/50">
                                <div class="ml-3 min-w-0">
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300 truncate block">{{ $group->group_name }}</span>
                                    <span class="text-xs text-gray-400 dark:text-gray-500">{{ $group->telegramBot->name ?? 'Unknown Bot' }}</span>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    @endif

                    <div class="mt-4 flex justify-end">
                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white font-medium text-sm shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Save
                        </button>
                    </div>
                </form>
            </div>
        </section>
        @endforeach

        <div class="mt-4">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
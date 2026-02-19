@extends('layouts.app')

@section('title', 'Permission Management')

@section('content')
<div class="space-y-8 min-w-0 max-w-5xl">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl sm:text-3xl font-bold bg-gradient-to-r from-blue-600 via-blue-700 to-cyan-600 dark:from-blue-400 dark:via-blue-500 dark:to-cyan-400 bg-clip-text text-transparent">
                Permission Management
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Control what each role can access across the application.</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('permissions.user-permissions') }}"
               class="inline-flex items-center px-4 py-2.5 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700/50 ring-1 ring-gray-200 dark:ring-gray-700 transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                User Permissions
            </a>
            <a href="{{ route('permissions.user-groups') }}"
               class="inline-flex items-center px-4 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 via-blue-600 to-cyan-500 dark:from-blue-600 dark:via-blue-700 dark:to-cyan-600 text-white font-medium text-sm shadow-lg shadow-blue-500/30 hover:shadow-xl hover:shadow-blue-500/40 hover:-translate-y-0.5 transition-all duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Group Access
            </a>
        </div>
    </div>

    <!-- Info Card -->
    <div class="glass-card p-4 border-l-4 border-blue-500 dark:border-blue-400">
        <div class="flex items-start space-x-3">
            <svg class="w-5 h-5 text-blue-500 dark:text-blue-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <p class="text-sm font-medium text-gray-900 dark:text-white">How permissions work</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                    <strong>Role Permissions</strong> (this page) apply to ALL users with that role.
                    Use <a href="{{ route('permissions.user-permissions') }}" class="text-blue-600 dark:text-blue-400 hover:underline font-medium">User Permissions</a> to override for specific users.
                    Use <a href="{{ route('permissions.user-groups') }}" class="text-blue-600 dark:text-blue-400 hover:underline font-medium">Group Access</a> to assign Telegram groups to users.
                </p>
            </div>
        </div>
    </div>

    <!-- Permission Grid per Role -->
    @foreach($manageableRoles as $role)
    <section class="glass-card overflow-hidden">
        <div class="border-b border-blue-100/50 dark:border-blue-900/30 px-6 sm:px-8 py-4
                    {{ $role->name === 'company_admin' ? 'bg-gradient-to-r from-amber-50/50 to-yellow-50/30 dark:from-amber-900/20 dark:to-yellow-900/10' : 'bg-gradient-to-r from-green-50/50 to-emerald-50/30 dark:from-green-900/20 dark:to-emerald-900/10' }}">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="flex items-center justify-center w-10 h-10 rounded-xl {{ $role->name === 'company_admin' ? 'bg-amber-100 dark:bg-amber-900/50' : 'bg-green-100 dark:bg-green-900/50' }}">
                        @if($role->name === 'company_admin')
                        <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        @else
                        <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        @endif
                    </div>
                    <div>
                        <h3 class="text-base font-semibold text-gray-900 dark:text-white capitalize">
                            {{ str_replace('_', ' ', $role->name) }}
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            {{ $role->name === 'company_admin' ? 'Applies to all company admins' : 'Applies to all regular users' }}
                        </p>
                    </div>
                </div>
                <span class="text-xs font-medium px-2.5 py-1 rounded-full {{ $role->name === 'company_admin' ? 'bg-amber-100 dark:bg-amber-500/15 text-amber-700 dark:text-amber-400' : 'bg-green-100 dark:bg-green-500/15 text-green-700 dark:text-green-400' }}">
                    {{ $role->permissions->count() }} permissions
                </span>
            </div>
        </div>

        <div class="p-6 sm:p-8">
            <form method="POST" action="{{ route('permissions.update-role', $role) }}">
                @csrf
                @method('PATCH')

                <div class="space-y-6">
                    @foreach($permissionGroups as $groupName => $group)
                    <div>
                        <div class="flex items-center space-x-2 mb-3">
                            <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $group['icon'] }}"/>
                            </svg>
                            <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">{{ $groupName }}</h4>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($group['permissions'] as $perm)
                            <label class="flex items-center p-3 rounded-xl cursor-pointer group
                                          hover:bg-gray-50 dark:hover:bg-gray-800/30
                                          ring-1 ring-gray-200/60 dark:ring-gray-700/40
                                          transition-colors">
                                <input type="checkbox"
                                       name="permissions[]"
                                       value="{{ $perm['name'] }}"
                                       {{ $role->hasPermissionTo($perm['name']) ? 'checked' : '' }}
                                       class="w-4 h-4 rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500 bg-white/50 dark:bg-gray-800/50">
                                <div class="ml-3 flex-1 min-w-0">
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white transition-colors">
                                        {{ $perm['label'] }}
                                    </span>
                                    <p class="text-xs text-gray-400 dark:text-gray-500 font-mono">{{ $perm['name'] }}</p>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @if(!$loop->last)
                    <div class="border-t border-gray-200/60 dark:border-gray-700/40"></div>
                    @endif
                    @endforeach
                </div>

                <div class="mt-8 flex justify-end">
                    <button type="submit"
                            class="inline-flex items-center px-6 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 via-blue-600 to-cyan-500 dark:from-blue-600 dark:via-blue-700 dark:to-cyan-600 text-white font-medium text-sm shadow-lg shadow-blue-500/30 hover:shadow-xl hover:shadow-blue-500/40 hover:-translate-y-0.5 transition-all duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Save {{ ucwords(str_replace('_', ' ', $role->name)) }} Permissions
                    </button>
                </div>
            </form>
        </div>
    </section>
    @endforeach
</div>
@endsection
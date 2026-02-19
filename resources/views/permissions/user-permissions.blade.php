@extends('layouts.app')

@section('title', 'User Permissions')

@section('content')
<div class="space-y-8 min-w-0 max-w-5xl">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl sm:text-3xl font-bold bg-gradient-to-r from-blue-600 via-blue-700 to-cyan-600 dark:from-blue-400 dark:via-blue-500 dark:to-cyan-400 bg-clip-text text-transparent">
                User Permissions
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Override role permissions for individual users. Uncheck to revoke a role permission.</p>
        </div>
        <a href="{{ route('permissions.index') }}"
           class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700/50 ring-1 ring-gray-200 dark:ring-gray-700 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Role Permissions
        </a>
    </div>

    <!-- Legend -->
    <div class="glass-card p-4 border-l-4 border-blue-500 dark:border-blue-400">
        <div class="flex items-start space-x-3">
            <svg class="w-5 h-5 text-blue-500 dark:text-blue-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div class="text-xs text-gray-600 dark:text-gray-400 space-y-1">
                <p><span class="inline-flex items-center"><span class="w-2.5 h-2.5 rounded-full bg-blue-500 mr-1.5"></span><span class="font-medium text-gray-700 dark:text-gray-300">Blue badge</span></span> = Permission comes from the user's role</p>
                <p><span class="inline-flex items-center"><span class="w-2.5 h-2.5 rounded-full bg-green-500 mr-1.5"></span><span class="font-medium text-gray-700 dark:text-gray-300">Green badge</span></span> = Extra permission given directly to this user</p>
                <p><span class="inline-flex items-center"><span class="w-2.5 h-2.5 rounded-full bg-red-500 mr-1.5"></span><span class="font-medium text-gray-700 dark:text-gray-300">Red strikethrough</span></span> = Role permission revoked for this user</p>
            </div>
        </div>
    </div>

    @if($users->isEmpty())
        <div class="glass-card p-12 text-center">
            <svg class="w-12 h-12 text-gray-300 dark:text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            <p class="text-gray-500 dark:text-gray-400">No manageable users found.</p>
        </div>
    @else
        @foreach($users as $targetUser)
        @php
            $rolePermissions = $targetUser->getPermissionsViaRoles()->pluck('name')->toArray();
            $directPermissions = $targetUser->getDirectPermissions()->pluck('name')->toArray();
            $revokedPermissions = $targetUser->getRevokedPermissions();
            $effectivePermissions = $targetUser->getEffectivePermissions();
        @endphp
        <section class="glass-card overflow-hidden" x-data="{ expanded: false }">
            <div class="px-6 sm:px-8 py-4 cursor-pointer hover:bg-gray-50/50 dark:hover:bg-gray-800/20 transition-colors"
                 @click="expanded = !expanded">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 via-blue-600 to-cyan-500 text-white font-semibold text-sm shadow-lg shadow-blue-500/30">
                            {{ substr($targetUser->name, 0, 1) }}
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 dark:text-white">{{ $targetUser->name }}</h3>
                            <div class="flex items-center space-x-2 mt-0.5">
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $targetUser->email }}</p>
                                <span class="text-xs px-1.5 py-0.5 rounded-md font-medium
                                    {{ $targetUser->role === 'company_admin'
                                        ? 'bg-amber-100 dark:bg-amber-500/15 text-amber-700 dark:text-amber-400'
                                        : 'bg-green-100 dark:bg-green-500/15 text-green-700 dark:text-green-400' }}">
                                    {{ ucwords(str_replace('_', ' ', $targetUser->role)) }}
                                </span>
                                @if($targetUser->company)
                                <span class="text-xs text-gray-400 dark:text-gray-500">• {{ $targetUser->company->name }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="text-right hidden sm:block">
                            <span class="text-xs font-medium text-gray-500 dark:text-gray-400">
                                {{ count($effectivePermissions) }} active permissions
                            </span>
                            @if(count($directPermissions) > 0)
                            <span class="text-xs text-green-600 dark:text-green-400 block">+{{ count($directPermissions) }} direct</span>
                            @endif
                            @if(count($revokedPermissions) > 0)
                            <span class="text-xs text-red-600 dark:text-red-400 block">-{{ count($revokedPermissions) }} revoked</span>
                            @endif
                        </div>
                        <svg class="w-5 h-5 text-gray-400 transition-transform duration-200" :class="expanded ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div x-show="expanded" x-collapse x-cloak>
                <div class="border-t border-gray-200/60 dark:border-gray-700/40 px-6 sm:px-8 py-6">
                    <form method="POST" action="{{ route('permissions.update-user-permissions', $targetUser) }}">
                        @csrf
                        @method('PATCH')

                        <div class="space-y-5">
                            @foreach($permissionGroups as $groupName => $group)
                            <div>
                                <div class="flex items-center space-x-2 mb-2">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $group['icon'] }}"/>
                                    </svg>
                                    <h4 class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ $groupName }}</h4>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                    @foreach($group['permissions'] as $perm)
                                    @php
                                        $isFromRole = in_array($perm['name'], $rolePermissions);
                                        $isDirect = in_array($perm['name'], $directPermissions);
                                        $isRevoked = in_array($perm['name'], $revokedPermissions);
                                        $isEffective = in_array($perm['name'], $effectivePermissions);
                                    @endphp
                                    <label class="flex items-center p-2.5 rounded-xl cursor-pointer group transition-colors
                                                  hover:bg-gray-50 dark:hover:bg-gray-800/30
                                                  ring-1 {{ $isRevoked ? 'ring-red-200/60 dark:ring-red-700/40 bg-red-50/30 dark:bg-red-900/10' : ($isDirect ? 'ring-green-200/60 dark:ring-green-700/40 bg-green-50/30 dark:bg-green-900/10' : 'ring-gray-200/60 dark:ring-gray-700/40') }}">
                                        <input type="checkbox"
                                               name="permissions[]"
                                               value="{{ $perm['name'] }}"
                                               {{ $isEffective ? 'checked' : '' }}
                                               class="w-4 h-4 rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500 bg-white/50 dark:bg-gray-800/50">
                                        <div class="ml-2.5 flex-1 min-w-0">
                                            <div class="flex items-center space-x-1.5">
                                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300 {{ $isRevoked ? 'line-through text-red-400 dark:text-red-500' : '' }}">
                                                    {{ $perm['label'] }}
                                                </span>
                                                @if($isFromRole && !$isRevoked)
                                                <span class="w-1.5 h-1.5 rounded-full bg-blue-500 flex-shrink-0" title="From role"></span>
                                                @endif
                                                @if($isDirect)
                                                <span class="w-1.5 h-1.5 rounded-full bg-green-500 flex-shrink-0" title="Direct permission"></span>
                                                @endif
                                                @if($isRevoked)
                                                <span class="w-1.5 h-1.5 rounded-full bg-red-500 flex-shrink-0" title="Revoked"></span>
                                                @endif
                                            </div>
                                        </div>
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                            @if(!$loop->last)
                            <div class="border-t border-gray-100 dark:border-gray-800"></div>
                            @endif
                            @endforeach
                        </div>

                        <div class="mt-6 flex items-center justify-between">
                            <p class="text-xs text-gray-400 dark:text-gray-500">
                                Uncheck a role permission to revoke it for this user only.
                            </p>
                            <button type="submit"
                                    class="inline-flex items-center px-5 py-2 rounded-xl bg-gradient-to-r from-blue-500 via-blue-600 to-cyan-500 text-white font-medium text-sm shadow-lg shadow-blue-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Save {{ $targetUser->name }}'s Permissions
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
        @endforeach

        <div class="mt-4">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
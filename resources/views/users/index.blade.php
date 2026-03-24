@extends('layouts.app')

@section('title', 'Users')

@section('content')
<div class="space-y-5">
    <div class="sm:flex sm:items-center sm:justify-between">
        <div>
            <h2 class="text-2xl sm:text-3xl font-black text-transparent bg-clip-text bg-gradient-to-r from-blue-500 to-cyan-400">User Management</h2>
            <p class="mt-1 text-sm text-gray-400 dark:text-gray-400">Track users, account security, and social registration sources.</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('users.create') }}" class="inline-flex items-center px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white text-sm font-semibold shadow-lg shadow-blue-500/30 hover:-translate-y-0.5 transition-all">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add User
            </a>
        </div>
    </div>

    <div class="glass-card overflow-hidden">
        <form method="GET" class="p-4 border-b border-white/10/50 dark:dark:border-white/12/40">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                <div class="md:col-span-8">
                    <div class="relative">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M16 10.5a5.5 5.5 0 11-11 0 5.5 5.5 0 0111 0z"/>
                        </svg>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or email..."
                            class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-sm text-white focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                <div class="md:col-span-2">
                    <select name="role" class="w-full py-2.5 px-3 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-sm text-white focus:ring-2 focus:ring-blue-500">
                        <option value="">All Roles</option>
                        <option value="super_admin" {{ request('role') === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                        <option value="company_admin" {{ request('role') === 'company_admin' ? 'selected' : '' }}>Company Admin</option>
                        <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>User</option>
                    </select>
                </div>
                <div class="md:col-span-2 flex gap-2">
                    <select name="status" class="flex-1 py-2.5 px-3 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-sm text-white focus:ring-2 focus:ring-blue-500">
                        <option value="">All Status</option>
                        <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>Verified</option>
                        <option value="unverified" {{ request('status') === 'unverified' ? 'selected' : '' }}>Unverified</option>
                    </select>
                    <button class="px-4 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition-colors">Go</button>
                </div>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-white/5/70 dark:bg-gray-900/40">
                    <tr class="text-xs uppercase tracking-wide text-gray-400 dark:text-gray-400">
                        <th class="px-4 py-3 text-left">User</th>
                        <th class="px-4 py-3 text-left">Email</th>
                        <th class="px-4 py-3 text-left">Role</th>
                        <th class="px-4 py-3 text-left">Email Status</th>
                        <th class="px-4 py-3 text-left">Registered Via</th>
                        <th class="px-4 py-3 text-left">Last Login Via</th>
                        <th class="px-4 py-3 text-left">2FA</th>
                        <th class="px-4 py-3 text-left">Terms</th>
                        <th class="px-4 py-3 text-left">Cookie Consent</th>
                        <th class="px-4 py-3 text-left">Joined</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100/70 dark:divide-gray-800/80">
                    @forelse($users as $user)
                        @php
                            $provider = $user->registered_via;
                            if (!$provider && $user->socialAccounts->isNotEmpty()) {
                                $provider = $user->socialAccounts->sortByDesc('created_at')->first()->provider;
                            }
                            $provider = $provider ?: 'email';
                            $lastLoginProvider = $user->last_login_via ?: 'email';
                        @endphp
                        <tr class="hover:bg-white/40 dark:hover:bg-gray-900/30 transition-colors">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full overflow-hidden bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                                        @if($user->avatar_url)
                                            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                                        @else
                                            <span class="text-xs font-bold text-gray-300 dark:text-gray-200">{{ $user->initials }}</span>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-semibold text-white">{{ $user->name }}</p>
                                        @if($user->id === auth()->id())
                                            <p class="text-[11px] text-cyan-600 dark:text-cyan-400">You</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-gray-300 dark:text-gray-300">{{ $user->email }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2 py-1 rounded-lg text-[11px] font-semibold {{ $user->role === 'super_admin' ? 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300' : 'bg-white/10 text-gray-300 dark:bg-gray-500/20 dark:text-gray-300' }}">
                                    {{ str_replace('_', ' ', ucfirst($user->role)) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                @if($user->email_verified_at)
                                    <span class="inline-flex items-center px-2 py-1 rounded-lg text-[11px] font-semibold bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300">Verified</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-1 rounded-lg text-[11px] font-semibold bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300">Unverified</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <x-provider-pill :provider="$provider" />
                            </td>
                            <td class="px-4 py-3">
                                <x-provider-pill :provider="$lastLoginProvider" />
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2 py-1 rounded-lg text-[11px] font-semibold {{ $user->hasTwoFactorEnabled() ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300' : 'bg-white/10 text-gray-300 dark:bg-gray-500/20 dark:text-gray-300' }}">
                                    {{ $user->hasTwoFactorEnabled() ? 'On' : 'Off' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                @if($user->agreed_to_terms_at)
                                    <span class="inline-flex items-center px-2 py-1 rounded-lg text-[11px] font-semibold bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300">Yes</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-1 rounded-lg text-[11px] font-semibold bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300">No</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2 py-1 rounded-lg text-[11px] font-semibold bg-slate-100 text-slate-700 dark:bg-slate-500/20 dark:text-slate-300">pending</span>
                            </td>
                            <td class="px-4 py-3 text-gray-400 dark:text-gray-400">{{ $user->created_at->format('M d, Y') }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('users.edit', $user) }}" class="text-blue-500 hover:text-blue-600" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5h2m-1 14v-6m9-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </a>
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Delete this user?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-500 hover:text-rose-600" title="Delete">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="px-6 py-14 text-center text-gray-400 dark:text-gray-400">No users found for current filters.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="px-4 py-3 border-t border-white/10/50 dark:dark:border-white/12/40">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Users')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="sm:flex sm:items-center sm:justify-between">
        <div class="gsap-header">
            <h2 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-blue-500 dark:from-purple-400 dark:to-blue-300 tracking-tight">
                👥 Users
            </h2>
            <p class="mt-1 text-sm font-medium text-gray-500 dark:text-gray-400">Manage system users and their roles</p>
        </div>
        <div class="mt-4 sm:mt-0 gsap-header">
            <a href="{{ route('users.create') }}" class="inline-flex items-center px-5 py-2.5 text-sm font-bold text-white bg-gradient-to-r from-purple-500 to-indigo-500 hover:from-purple-600 hover:to-indigo-600 rounded-2xl shadow-md shadow-purple-500/30 hover:shadow-lg hover:shadow-purple-500/50 transition-all duration-300 transform hover:-translate-y-0.5">
                <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add User
            </a>
        </div>
    </div>

    {{-- Table Container --}}
    <div class="bg-white/60 dark:bg-gray-800/40 backdrop-blur-xl border border-white/60 dark:border-gray-700/50 shadow-xl shadow-gray-200/20 dark:shadow-black/20 rounded-3xl overflow-hidden gsap-table-container">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200/50 dark:divide-gray-700/50">
                <thead class="bg-white/40 dark:bg-gray-900/40 backdrop-blur-md">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">User</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Company</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Role</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100/50 dark:divide-gray-700/30">
                    @forelse($users as $user)
                    <tr class="gsap-row hover:bg-white/50 dark:hover:bg-gray-700/30 transition-colors duration-200">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="gsap-avatar flex-shrink-0 h-10 w-10 bg-gradient-to-br from-indigo-100 to-purple-100 dark:from-indigo-500/20 dark:to-purple-500/20 rounded-xl flex items-center justify-center shadow-sm border border-white/50 dark:border-gray-600/50">
                                    <span class="text-indigo-600 dark:text-indigo-400 font-bold text-sm">{{ substr($user->name, 0, 2) }}</span>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-bold text-gray-900 dark:text-white">{{ $user->name }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ $user->email }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-bold text-gray-600 dark:text-gray-300">{{ $user->company->name ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-3 py-1 rounded-xl text-[11px] font-bold shadow-sm backdrop-blur-sm border
                                @if($user->role === 'super_admin') bg-purple-100/80 text-purple-700 border-purple-200 dark:bg-purple-500/20 dark:text-purple-400 dark:border-purple-500/30
                                @elseif($user->role === 'company_admin') bg-blue-100/80 text-blue-700 border-blue-200 dark:bg-blue-500/20 dark:text-blue-400 dark:border-blue-500/30
                                @else bg-gray-100/80 text-gray-700 border-gray-200 dark:bg-gray-500/20 dark:text-gray-400 dark:border-gray-500/30
                                @endif">
                                {{ str_replace('_', ' ', ucfirst($user->role)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-bold space-x-3">
                            <a href="{{ route('users.edit', $user) }}" class="gsap-action inline-block text-blue-500 hover:text-blue-700 dark:hover:text-blue-400 transition-colors">Edit</a>
                            @if($user->id !== auth()->id())
                            <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="gsap-action inline-block text-red-500 hover:text-red-700 dark:hover:text-red-400 transition-colors">Delete</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-500 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white">No users</h3>
                            <p class="mt-1 text-sm font-medium text-gray-500 dark:text-gray-400">Get started by creating a new user.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
        <div class="px-6 py-4 bg-white/30 dark:bg-gray-900/30 border-t border-gray-100/50 dark:border-gray-700/50 backdrop-blur-md">
            {{ $users->links() }}
        </div>
        @endif
    </div>
</div>

{{-- GSAP Scripts --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        // Initial entrance animation
        gsap.fromTo(".gsap-header", 
            { opacity: 0, y: -20 }, 
            { opacity: 1, y: 0, duration: 0.6, stagger: 0.1, ease: "power3.out" }
        );
        
        gsap.fromTo(".gsap-table-container",
            { opacity: 0, scale: 0.98 },
            { opacity: 1, scale: 1, duration: 0.6, delay: 0.2, ease: "power3.out" }
        );

        gsap.fromTo(".gsap-row", 
            { opacity: 0, x: -15 }, 
            { opacity: 1, x: 0, duration: 0.4, stagger: 0.05, delay: 0.4, ease: "power2.out" }
        );

        // Interactive hover effects
        const rows = document.querySelectorAll('.gsap-row');
        rows.forEach(row => {
            const avatar = row.querySelector('.gsap-avatar');
            const actions = row.querySelectorAll('.gsap-action');
            
            row.addEventListener('mouseenter', () => {
                if(avatar) gsap.to(avatar, { scale: 1.15, rotation: 5, duration: 0.4, ease: "back.out(2)" });
                if(actions.length) gsap.to(actions, { x: -3, stagger: 0.05, duration: 0.2, ease: "power1.out" });
            });
            
            row.addEventListener('mouseleave', () => {
                if(avatar) gsap.to(avatar, { scale: 1, rotation: 0, duration: 0.3, ease: "power2.out" });
                if(actions.length) gsap.to(actions, { x: 0, duration: 0.2, ease: "power1.out" });
            });
        });
    });
</script>
@endsection
@extends('layouts.app')

@section('title', 'Audit Logs')

@section('content')
<div class="space-y-6" x-data="auditManager()">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl sm:text-3xl font-bold bg-gradient-to-r from-blue-600 via-blue-700 to-cyan-600 dark:from-blue-400 dark:via-blue-500 dark:to-cyan-400 bg-clip-text text-transparent">
                Audit Logs
            </h2>
            <p class="mt-1 text-sm text-gray-400 dark:text-gray-400">Forward history and activity log.</p>
        </div>
        <div class="flex items-center gap-2">
            @can('export_audit_logs')
            <a href="{{ route('audit.export', request()->query()) }}" class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-medium text-gray-300 ring-1 ring-gray-200 dark:ring-gray-700 hover:bg-white/10 dark:hover:bg-gray-700/50 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Export CSV
            </a>
            @endcan

            <!-- Bulk Delete Button -->
            <button x-show="selectedIds.length > 0" x-cloak
                    @click="bulkDelete()"
                    class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-medium text-red-600 dark:text-red-400 ring-1 ring-red-200 dark:ring-red-700 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                Delete (<span x-text="selectedIds.length"></span>)
            </button>
        </div>
    </div>

    @if(session('success'))
    <div class="rounded-xl bg-green-50 dark:bg-green-900/20 p-4 ring-1 ring-green-200 dark:ring-green-800">
        <p class="text-sm text-green-700 dark:text-green-400">✅ {{ session('success') }}</p>
    </div>
    @endif

    <div id="audit-live-toast" class="hidden rounded-xl bg-blue-50 dark:bg-blue-900/20 p-4 ring-1 ring-blue-200 dark:ring-blue-700">
        <p class="text-sm text-blue-700 dark:text-blue-300">New audit activity received in real time.</p>
    </div>

    <!-- Filters -->
    <div class="glass-card p-4 sm:p-6">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div>
                <label class="block text-xs font-medium text-gray-400 dark:text-gray-400 mb-1">Bot</label>
                <select name="bot_id" class="w-full px-3 py-2 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="">All Bots</option>
                    @foreach($bots as $bot)
                    <option value="{{ $bot->id }}" {{ request('bot_id') == $bot->id ? 'selected' : '' }}>{{ $bot->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-400 dark:text-gray-400 mb-1">Keyword</label>
                <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="e.g. /sale" class="w-full px-3 py-2 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white text-sm focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-400 dark:text-gray-400 mb-1">Type</label>
                <select name="message_type" class="w-full px-3 py-2 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="">All Types</option>
                    @foreach(['text','photo','video','document','audio','voice','video_note','animation','sticker','location','contact'] as $type)
                    <option value="{{ $type }}" {{ request('message_type') == $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-400 dark:text-gray-400 mb-1">From</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full px-3 py-2 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white text-sm focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="flex items-end gap-2">
                <div class="flex-1">
                    <label class="block text-xs font-medium text-gray-400 dark:text-gray-400 mb-1">To</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full px-3 py-2 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <button type="submit" class="px-4 py-2 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white text-sm font-medium shadow-lg shadow-blue-500/25 hover:shadow-xl transition-all">
                    Filter
                </button>
                @if(request()->hasAny(['bot_id','keyword','message_type','date_from','date_to']))
                <a href="{{ route('audit.index') }}" class="px-3 py-2 rounded-xl text-sm text-gray-400 dark:text-gray-400 hover:bg-white/10 dark:hover:bg-gray-700/50 ring-1 ring-gray-200 dark:ring-gray-700">
                    Clear
                </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Results -->
    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-white/5/50 dark:bg-white/5/30">
                    <tr>
                        <th class="px-4 py-3 w-10">
                            <input type="checkbox" @change="toggleAll($event)" class="h-4 w-4 rounded border-white/10 dark:border-white/10 text-blue-600 focus:ring-blue-500">
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">User</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Type</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Keyword</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Target</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Message</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Date</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-400 dark:text-gray-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody id="audit-log-table-body" class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($logs as $log)
                    <tr class="hover:bg-white/10/50 dark:hover:bg-gray-800/30 transition-colors" :class="selectedIds.includes({{ $log->id }}) ? 'bg-blue-50/50 dark:bg-blue-900/10' : ''">
                        <td class="px-4 py-3">
                            <input type="checkbox" value="{{ $log->id }}" @change="toggleId({{ $log->id }})" :checked="selectedIds.includes({{ $log->id }})" class="h-4 w-4 rounded border-white/10 dark:border-white/10 text-blue-600 focus:ring-blue-500">
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center space-x-2">
                                <x-telegram-avatar :avatar-url="$log->from_avatar_url" :username="$log->from_username" size="sm" />
                                <div>
                                    <p class="text-sm font-medium text-blue-300 dark:text-indigo-400">&#64;{{ $log->from_username }}</p>
                                    <p class="text-xs text-gray-400 dark:text-gray-400 font-mono">{{ $log->from_user_id }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            @php
                                $typeBg = match($log->message_type) {
                                    'photo' => 'bg-green-100 dark:bg-green-500/15 text-green-700 dark:text-green-400',
                                    'video', 'video_note' => 'bg-purple-100 dark:bg-purple-500/15 text-purple-700 dark:text-purple-400',
                                    'document' => 'bg-orange-100 dark:bg-orange-500/15 text-orange-700 dark:text-orange-400',
                                    'audio', 'voice' => 'bg-pink-100 dark:bg-pink-500/15 text-pink-700 dark:text-pink-400',
                                    'sticker', 'animation' => 'bg-yellow-100 dark:bg-yellow-500/15 text-yellow-700 dark:text-yellow-400',
                                    default => 'bg-white/10 dark:bg-gray-700 text-gray-300',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $typeBg }}">
                                {{ $log->message_type_icon }} {{ ucfirst($log->message_type) }}
                            </span>
                            @if($log->has_media)
                            <span class="ml-1 text-xs text-gray-400" title="{{ $log->media_file_size_human }}">
                                📎
                            </span>
                            @endif
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 dark:bg-blue-500/15 text-blue-800 dark:text-blue-400">
                                {{ $log->keyword_used }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="text-sm text-gray-200 dark:text-gray-300 max-w-[200px] truncate">
                                @php $targets = $log->target_group_names; @endphp
                                @if(count($targets) > 0)
                                    {{ implode(', ', array_slice($targets, 0, 2)) }}
                                    @if(count($targets) > 2)
                                        <span class="text-gray-400 dark:text-gray-400">+{{ count($targets) - 2 }}</span>
                                    @endif
                                @else
                                    {{ count($log->to_group_ids) }} group(s)
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-sm text-gray-400 dark:text-gray-400 max-w-[200px] truncate">
                                {{ Str::limit($log->message_content, 40) }}
                            </p>
                            @if($log->has_media && $log->media_dimensions)
                            <p class="text-xs text-gray-400 dark:text-gray-400">{{ $log->media_dimensions }} • {{ $log->media_file_size_human }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="text-sm text-gray-400 dark:text-gray-400">{{ $log->forwarded_at->diffForHumans() }}</div>
                            <div class="text-xs text-gray-400 dark:text-gray-400">{{ $log->forwarded_at->format('M d, H:i') }}</div>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap text-right">
                            <div class="flex items-center justify-end space-x-1">
                                <a href="{{ route('audit.show', $log) }}" class="p-1.5 rounded-lg text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/20 transition-colors" title="View details">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                <form method="POST" action="{{ route('audit.destroy', $log) }}" onsubmit="return confirm('Delete this log entry?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg text-gray-400 hover:text-red-600 dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors" title="Delete">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <p class="mt-2 text-sm text-gray-400 dark:text-gray-400">No logs found</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination + Delete All -->
        @if($logs->hasPages() || $logs->total() > 0)
        <div class="px-6 py-4 border-t border-white/10 dark:dark:border-white/12 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="text-sm text-gray-400 dark:text-gray-400">
                Showing {{ $logs->firstItem() }}–{{ $logs->lastItem() }} of {{ $logs->total() }} results
            </div>
            <div class="flex items-center gap-3">
                @if($logs->total() > 0 && (auth()->user()->isSuperAdmin() || auth()->user()->isCompanyAdmin()))
                <form method="POST" action="{{ route('audit.delete-all', request()->query()) }}" onsubmit="return confirm('Delete ALL {{ $logs->total() }} matching logs? This cannot be undone.')">
                    @csrf
                    @foreach(request()->query() as $key => $value)
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach
                    <button type="submit" class="text-xs text-red-500 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300 underline">
                        Delete all {{ $logs->total() }} logs
                    </button>
                </form>
                @endif
                {{ $logs->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

<script>
function auditManager() {
    return {
        selectedIds: [],
        toggleAll(event) {
            if (event.target.checked) {
                this.selectedIds = @json($logs->pluck('id'));
            } else {
                this.selectedIds = [];
            }
        },
        toggleId(id) {
            if (this.selectedIds.includes(id)) {
                this.selectedIds = this.selectedIds.filter(i => i !== id);
            } else {
                this.selectedIds.push(id);
            }
        },
        bulkDelete() {
            if (!confirm(`Delete ${this.selectedIds.length} selected log(s)?`)) return;

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("audit.bulk-delete") }}';

            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '{{ csrf_token() }}';
            form.appendChild(csrf);

            this.selectedIds.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = id;
                form.appendChild(input);
            });

            document.body.appendChild(form);
            form.submit();
        }
    };
}

document.addEventListener('DOMContentLoaded', function () {
    const userId = {{ (int) auth()->id() }};
    if (!window.Echo || !userId) return;

    window.Echo.private('audit.' + userId).listen('NewAuditLog', (e) => {
        const tbody = document.getElementById('audit-log-table-body');
        const toast = document.getElementById('audit-live-toast');
        if (!tbody) return;

        const row = document.createElement('tr');
        row.className = 'bg-blue-50/40 dark:bg-blue-900/10';
        row.innerHTML = `
            <td class="px-4 py-3"><input type="checkbox" disabled class="h-4 w-4 rounded border-white/10 dark:border-white/10"></td>
            <td class="px-4 py-3 text-sm text-gray-300" colspan="2">System</td>
            <td class="px-4 py-3"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 dark:bg-blue-500/15 text-blue-800 dark:text-blue-400">${e.type || 'audit'}</span></td>
            <td class="px-4 py-3 text-sm text-gray-300" colspan="2">${e.description || 'New audit entry'}</td>
            <td class="px-4 py-3 text-sm text-gray-400 dark:text-gray-400">${e.created_at || ''}</td>
            <td class="px-4 py-3 text-right text-xs text-gray-400">Live</td>
        `;
        tbody.prepend(row);

        if (toast) {
            toast.classList.remove('hidden');
            setTimeout(() => toast.classList.add('hidden'), 3000);
        }
    });
});
</script>
@endsection
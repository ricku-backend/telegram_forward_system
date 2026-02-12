@extends('layouts.app')

@section('title', 'Telegram Bots')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="sm:flex sm:items-center sm:justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Telegram Bots</h2>
            <p class="mt-1 text-sm text-gray-600">Manage your Telegram bots and webhooks</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('bots.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Bot
            </a>
        </div>
    </div>

    <!-- Bots Table -->
    <div class="bg-white shadow-sm rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bot Name</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Company</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Webhook</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Groups</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($bots as $bot)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $bot->name }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-500">
                            @if($bot->bot_username)
                                <a href="https://t.me/{{ $bot->bot_username }}" target="_blank" class="text-indigo-600 hover:text-indigo-900">
                                    {{ '@' . $bot->bot_username }}
                                </a>
                            @else
                                -
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-500">{{ $bot->company->name ?? '-' }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($bot->is_active)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <svg class="-ml-0.5 mr-1.5 h-2 w-2 text-green-400" fill="currentColor" viewBox="0 0 8 8">
                                <circle cx="4" cy="4" r="3"/>
                            </svg>
                            Active
                        </span>
                        @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                            Inactive
                        </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <button onclick="checkWebhook({{ $bot->id }})" class="text-xs text-gray-500 hover:text-gray-700 focus:outline-none">
                            <span id="webhook-status-{{ $bot->id }}">Check...</span>
                        </button>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $bot->groups->count() }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <div class="flex items-center justify-end space-x-3">
                            <a href="{{ route('bots.show', $bot) }}" class="text-indigo-600 hover:text-indigo-900">View</a>
                            <a href="{{ route('bots.edit', $bot) }}" class="text-blue-600 hover:text-blue-900">Edit</a>
                            <form action="{{ route('bots.set-webhook', $bot) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-yellow-600 hover:text-yellow-900">Set Webhook</button>
                            </form>
                            <form action="{{ route('bots.destroy', $bot) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No bots</h3>
                        <p class="mt-1 text-sm text-gray-500">Get started by creating a new bot.</p>
                        <div class="mt-6">
                            <a href="{{ route('bots.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                                Add Bot
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($bots->hasPages())
    <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
        {{ $bots->links() }}
    </div>
    @endif
</div>

<script>
function checkWebhook(botId) {
    const statusEl = document.getElementById(`webhook-status-${botId}`);
    statusEl.innerHTML = '<span class="text-gray-400">Checking...</span>';
    
    fetch(`/bots/${botId}/webhook-info`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.webhook.url) {
                const isCorrect = data.webhook.url === data.expected_url;
                statusEl.innerHTML = isCorrect 
                    ? '<span class="text-green-600">✓ Active</span>'
                    : '<span class="text-orange-600">⚠ Wrong URL</span>';
            } else {
                statusEl.innerHTML = '<span class="text-red-600">✗ Not Set</span>';
            }
        })
        .catch(() => {
            statusEl.innerHTML = '<span class="text-red-600">Error</span>';
        });
}

// Auto-check webhooks on page load
document.addEventListener('DOMContentLoaded', function() {
    @foreach($bots as $bot)
        checkWebhook({{ $bot->id }});
    @endforeach
});
</script>
@endsection

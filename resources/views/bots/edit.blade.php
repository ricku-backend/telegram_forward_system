@extends('layouts.app')

@section('title', 'Edit Bot')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="mb-6">
        <a href="{{ route('bots.index') }}" class="text-sm text-gray-400 hover:text-gray-200">
            ← Back to Bots
        </a>
    </div>

    {{-- Success Message --}}
    @if (session('success'))
        <div class="rounded-md bg-green-50 p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-800">
                        {{ session('success') }}
                    </p>
                </div>
            </div>
        </div>
    @endif

    {{-- Error Messages --}}
    @if ($errors->any())
        <div class="rounded-md bg-red-50 p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">
                        There were errors with your submission
                    </h3>
                    <div class="mt-2 text-sm text-red-700">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Bot Edit Form -->
    <div class="bg-white/5 shadow-sm rounded-lg">
        <div class="px-6 py-5 border-b border-white/10">
            <h3 class="text-lg leading-6 font-medium text-gray-200">Edit Bot</h3>
            <p class="mt-1 text-sm text-gray-400">Update bot configuration</p>
        </div>

        <form action="{{ route('bots.update', $bot) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="company_id" class="block text-sm font-medium text-gray-300">Company</label>
                <select id="company_id" name="company_id" required class="mt-1 block w-full rounded-md border-white/10 shadow-sm focus:border-indigo-500 focus:ring-blue-500 sm:text-sm">
                    @foreach($companies as $company)
                    <option value="{{ $company->id }}" {{ old('company_id', $bot->company_id) == $company->id ? 'selected' : '' }}>
                        {{ $company->name }}
                    </option>
                    @endforeach
                </select>
                @error('company_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="name" class="block text-sm font-medium text-gray-300">Bot Name</label>
                <input type="text" name="name" id="name" value="{{ old('name', $bot->name) }}" required class="mt-1 block w-full rounded-md border-white/10 shadow-sm focus:border-indigo-500 focus:ring-blue-500 sm:text-sm">
                @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="bot_token" class="block text-sm font-medium text-gray-300">Bot Token</label>
                <input type="text" name="bot_token" id="bot_token" value="{{ old('bot_token', $bot->bot_token) }}" required class="mt-1 block w-full rounded-md border-white/10 shadow-sm focus:border-indigo-500 focus:ring-blue-500 sm:text-sm font-mono text-xs">
                @error('bot_token')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $bot->is_active) ? 'checked' : '' }} class="h-4 w-4 rounded border-white/10 text-blue-300 focus:ring-blue-500">
                <label for="is_active" class="ml-2 block text-sm text-gray-200">Active</label>
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('bots.index') }}" class="px-4 py-2 border border-white/10 rounded-md shadow-sm text-sm font-medium text-gray-300 bg-white/5 hover:bg-white/10">
                    Cancel
                </a>
                <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">
                    Update Bot
                </button>
            </div>
        </form>
    </div>

    <!-- Webhook Configuration -->
    <div class="bg-white/5 shadow-sm rounded-lg">
        <div class="px-6 py-5 border-b border-white/10">
            <h3 class="text-lg leading-6 font-medium text-gray-200">Webhook Configuration</h3>
            <p class="mt-1 text-sm text-gray-400">Manage webhook settings for this bot</p>
        </div>
        <div class="p-6 space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Webhook URL</label>
                <div class="flex items-center space-x-2">
                    <input type="text" id="webhook-url" readonly value="{{ route('telegram.webhook', ['webhook_token' => $bot->webhook_token]) }}" class="flex-1 block w-full rounded-md border-white/10 bg-white/5 shadow-sm text-xs font-mono">
                    <button onclick="copyWebhookUrl()" class="px-3 py-2 border border-white/10 rounded-md text-sm text-gray-300 bg-white/5 hover:bg-white/10">
                        Copy
                    </button>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                <form action="{{ route('bots.set-webhook', $bot) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">
                        Set Webhook
                    </button>
                </form>

                <button onclick="checkWebhookStatus()" class="px-4 py-2 border border-white/10 rounded-md shadow-sm text-sm font-medium text-gray-300 bg-white/5 hover:bg-white/10">
                    Check Status
                </button>
            </div>

            <div id="webhook-status" class="hidden mt-4 rounded-md p-4"></div>
        </div>
    </div>
</div>

<script>
function copyWebhookUrl() {
    const input = document.getElementById('webhook-url');
    input.select();
    document.execCommand('copy');
    alert('Webhook URL copied to clipboard!');
}

function checkWebhookStatus() {
    const statusDiv = document.getElementById('webhook-status');
    statusDiv.className = 'mt-4 rounded-md p-4 bg-blue-50';
    statusDiv.innerHTML = '<p class="text-sm text-blue-700">Checking webhook status...</p>';
    statusDiv.classList.remove('hidden');

    fetch(`/bots/{{ $bot->id }}/webhook-info`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (data.webhook.url) {
                    const isCorrect = data.webhook.url === data.expected_url;
                    statusDiv.className = isCorrect ? 'mt-4 rounded-md p-4 bg-green-50' : 'mt-4 rounded-md p-4 bg-orange-50';
                    statusDiv.innerHTML = `
                        <div class="text-sm">
                            <p class="${isCorrect ? 'text-green-800' : 'text-orange-800'} font-medium mb-2">
                                ${isCorrect ? '✓ Webhook is configured correctly' : '⚠ Webhook URL mismatch'}
                            </p>
                            <p class="text-gray-400"><strong>Current:</strong> ${data.webhook.url}</p>
                            <p class="text-gray-400"><strong>Expected:</strong> ${data.expected_url}</p>
                            ${data.webhook.pending_update_count > 0 ? `<p class="text-gray-400 mt-2"><strong>Pending updates:</strong> ${data.webhook.pending_update_count}</p>` : ''}
                            ${data.webhook.last_error_message ? `<p class="text-red-600 mt-2"><strong>Last error:</strong> ${data.webhook.last_error_message}</p>` : ''}
                        </div>
                    `;
                } else {
                    statusDiv.className = 'mt-4 rounded-md p-4 bg-red-50';
                    statusDiv.innerHTML = '<p class="text-sm text-red-800">✗ Webhook is not set. Click "Set Webhook" button above.</p>';
                }
            } else {
                statusDiv.className = 'mt-4 rounded-md p-4 bg-red-50';
                statusDiv.innerHTML = `<p class="text-sm text-red-800">Error: ${data.error}</p>`;
            }
        })
        .catch(error => {
            statusDiv.className = 'mt-4 rounded-md p-4 bg-red-50';
            statusDiv.innerHTML = '<p class="text-sm text-red-800">Failed to check webhook status</p>';
        });
}
</script>
@endsection

@extends('layouts.app')

@section('title', 'Log Details')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('audit.index') }}" class="text-sm text-gray-600 hover:text-gray-900">← Back to Audit Logs</a>
    </div>

    <div class="bg-white shadow-sm rounded-lg overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Forward Log Details</h3>
            <p class="mt-1 text-sm text-gray-500">{{ $log->forwarded_at->format('F d, Y \a\t H:i:s') }}</p>
        </div>

        <div class="px-6 py-5 space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <h4 class="text-sm font-medium text-gray-500">From User</h4>
                    <p class="mt-1 text-sm text-gray-900">{{ $log->from_username }}</p>
                    <p class="text-xs text-gray-500">User ID: {{ $log->from_user_id }}</p>
                </div>

                <div>
                    <h4 class="text-sm font-medium text-gray-500">Bot</h4>
                    <p class="mt-1 text-sm text-gray-900">{{ $log->telegramBot->name }}</p>
                </div>
            </div>

            <div>
                <h4 class="text-sm font-medium text-gray-500">Keyword Used</h4>
                <span class="mt-1 inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-indigo-100 text-indigo-800">
                    {{ $log->keyword_used }}
                </span>
            </div>

            <div>
                <h4 class="text-sm font-medium text-gray-500">Message Type</h4>
                <span class="mt-1 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                    {{ $log->message_type }}
                </span>
            </div>

            @if($log->message_content)
            <div>
                <h4 class="text-sm font-medium text-gray-500">Message Content</h4>
                <div class="mt-1 p-3 bg-gray-50 rounded-md">
                    <p class="text-sm text-gray-900 whitespace-pre-wrap">{{ $log->message_content }}</p>
                </div>
            </div>
            @endif

            <div>
                <h4 class="text-sm font-medium text-gray-500">Forwarded To ({{ count($log->to_group_ids) }} groups)</h4>
                <div class="mt-2 flex flex-wrap gap-2">
                    @foreach($log->to_group_ids as $groupId)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        {{ $groupId }}
                    </span>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Chat ID</h4>
                    <p class="mt-1 text-sm text-gray-900 font-mono">{{ $log->from_chat_id }}</p>
                </div>

                <div>
                    <h4 class="text-sm font-medium text-gray-500">Message ID</h4>
                    <p class="mt-1 text-sm text-gray-900 font-mono">{{ $log->message_id }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

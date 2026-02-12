@extends('layouts.app')

@section('title', 'Scheduled Message Details')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('scheduled.index') }}" class="text-sm text-gray-600 hover:text-gray-900">← Back to Scheduled</a>
    </div>

    <div class="bg-white shadow-sm rounded-lg overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Scheduled Message Details</h3>
        </div>

        <div class="px-6 py-5 space-y-4">
            <div>
                <h4 class="text-sm font-medium text-gray-500">Status</h4>
                <div class="mt-1">
                    @if($scheduled->is_sent)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">Sent</span>
                    <p class="text-xs text-gray-500 mt-1">Sent at: {{ $scheduled->sent_at->format('M d, Y H:i') }}</p>
                    @elseif($scheduled->scheduled_at <= now())
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">Failed</span>
                    @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">Pending</span>
                    @endif
                </div>
            </div>

            <div>
                <h4 class="text-sm font-medium text-gray-500">Bot</h4>
                <p class="mt-1 text-sm text-gray-900">{{ $scheduled->telegramBot->name }}</p>
            </div>

            <div>
                <h4 class="text-sm font-medium text-gray-500">Message</h4>
                <div class="mt-1 p-3 bg-gray-50 rounded-md">
                    <p class="text-sm text-gray-900 whitespace-pre-wrap">{{ $scheduled->message_content }}</p>
                </div>
            </div>

            <div>
                <h4 class="text-sm font-medium text-gray-500">Target Groups ({{ count($scheduled->target_group_ids) }})</h4>
                <p class="mt-1 text-sm text-gray-900">{{ count($scheduled->target_group_ids) }} groups selected</p>
            </div>

            <div>
                <h4 class="text-sm font-medium text-gray-500">Scheduled For</h4>
                <p class="mt-1 text-sm text-gray-900">{{ $scheduled->scheduled_at->format('F d, Y \a\t H:i') }}</p>
                <p class="text-xs text-gray-500">{{ $scheduled->scheduled_at->diffForHumans() }}</p>
            </div>

            <div>
                <h4 class="text-sm font-medium text-gray-500">Created By</h4>
                <p class="mt-1 text-sm text-gray-900">{{ $scheduled->created_by_username }}</p>
            </div>
        </div>

        @if(!$scheduled->is_sent)
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end space-x-3">
            <a href="{{ route('scheduled.edit', $scheduled) }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">Edit</a>
            <form action="{{ route('scheduled.destroy', $scheduled) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 border border-red-300 rounded-md shadow-sm text-sm font-medium text-red-700 bg-white hover:bg-red-50">Delete</button>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection

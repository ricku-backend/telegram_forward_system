@extends('layouts.app')

@section('title', 'Bot Details')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('bots.index') }}" class="text-sm text-gray-600 hover:text-gray-900">
            ← Back to Bots
        </a>
    </div>

    <div class="bg-white shadow-sm rounded-lg overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-200 flex justify-between items-center">
            <div>
                <h3 class="text-lg leading-6 font-medium text-gray-900">{{ $bot->name }}</h3>
                <p class="mt-1 text-sm text-gray-500">@if($bot->bot_username) {{ '@' . $bot->bot_username }} @endif</p>
            </div>
            <div>
                @if($bot->is_active)
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">Active</span>
                @else
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">Inactive</span>
                @endif
            </div>
        </div>

        <div class="px-6 py-5 space-y-4">
            <div>
                <h4 class="text-sm font-medium text-gray-500">Company</h4>
                <p class="mt-1 text-sm text-gray-900">{{ $bot->company->name ?? '-' }}</p>
            </div>

            <div>
                <h4 class="text-sm font-medium text-gray-500">Webhook URL</h4>
                <p class="mt-1 text-sm text-gray-900 font-mono bg-gray-50 p-2 rounded break-all">
                    {{ route('telegram.webhook', ['webhook_token' => $bot->webhook_token]) }}
                </p>
            </div>

            <div>
                <h4 class="text-sm font-medium text-gray-500">Groups ({{ $bot->groups->count() }})</h4>
                @if($bot->groups->count() > 0)
                <ul class="mt-2 divide-y divide-gray-200 border rounded">
                    @foreach($bot->groups as $group)
                    <li class="px-4 py-3 flex justify-between items-center">
                        <span class="text-sm text-gray-900">{{ $group->group_name }}</span>
                        <span class="text-xs text-gray-500">{{ $group->department ?? '-' }}</span>
                    </li>
                    @endforeach
                </ul>
                @else
                <p class="mt-1 text-sm text-gray-500">No groups configured</p>
                @endif
            </div>

            <div>
                <h4 class="text-sm font-medium text-gray-500">Keywords ({{ $bot->keywords->count() }})</h4>
                @if($bot->keywords->count() > 0)
                <div class="mt-2 flex flex-wrap gap-2">
                    @foreach($bot->keywords as $keyword)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-800">
                        {{ $keyword->keyword }}
                    </span>
                    @endforeach
                </div>
                @else
                <p class="mt-1 text-sm text-gray-500">No keywords configured</p>
                @endif
            </div>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end space-x-3">
            <a href="{{ route('bots.edit', $bot) }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                Edit Bot
            </a>
        </div>
    </div>
</div>
@endsection

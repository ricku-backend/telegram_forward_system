@extends('layouts.app')

@section('title', 'Company Details')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('companies.index') }}" class="text-sm text-gray-600 hover:text-gray-900">← Back to Companies</a>
    </div>

    <div class="bg-white shadow-sm rounded-lg overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-200 flex justify-between items-center">
            <div>
                <h3 class="text-lg leading-6 font-medium text-gray-900">{{ $company->name }}</h3>
                <p class="mt-1 text-sm text-gray-500">{{ $company->slug }}</p>
            </div>
            <div>
                @if($company->is_active)
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">Active</span>
                @else
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">Inactive</span>
                @endif
            </div>
        </div>

        <div class="px-6 py-5 space-y-6">
            <!-- Stats -->
            <div class="grid grid-cols-3 gap-4">
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="text-2xl font-bold text-gray-900">{{ $company->users->count() }}</div>
                    <div class="text-sm text-gray-500">Users</div>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="text-2xl font-bold text-gray-900">{{ $company->telegramBots->count() }}</div>
                    <div class="text-sm text-gray-500">Bots</div>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="text-2xl font-bold text-gray-900">{{ $company->telegramBots->sum(fn($bot) => $bot->groups->count()) }}</div>
                    <div class="text-sm text-gray-500">Total Groups</div>
                </div>
            </div>

            <!-- Users -->
            <div>
                <h4 class="text-sm font-medium text-gray-900 mb-3">Users ({{ $company->users->count() }})</h4>
                @if($company->users->count() > 0)
                <div class="border rounded-lg divide-y">
                    @foreach($company->users as $user)
                    <div class="px-4 py-3 flex justify-between items-center">
                        <div>
                            <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                            <div class="text-xs text-gray-500">{{ $user->email }}</div>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            {{ $user->role }}
                        </span>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-sm text-gray-500">No users yet</p>
                @endif
            </div>

            <!-- Bots -->
            <div>
                <h4 class="text-sm font-medium text-gray-900 mb-3">Telegram Bots ({{ $company->telegramBots->count() }})</h4>
                @if($company->telegramBots->count() > 0)
                <div class="border rounded-lg divide-y">
                    @foreach($company->telegramBots as $bot)
                    <div class="px-4 py-3 flex justify-between items-center">
                        <div>
                            <div class="text-sm font-medium text-gray-900">{{ $bot->name }}</div>
                            <div class="text-xs text-gray-500">@if($bot->bot_username) {{ '@' . $bot->bot_username }} @endif</div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="text-xs text-gray-500">{{ $bot->groups->count() }} groups</span>
                            @if($bot->is_active)
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Active</span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-sm text-gray-500">No bots configured</p>
                @endif
            </div>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end space-x-3">
            <a href="{{ route('companies.edit', $company) }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">Edit Company</a>
        </div>
    </div>
</div>
@endsection

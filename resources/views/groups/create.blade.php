@extends('layouts.app')

@section('title', 'Add Group')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('groups.index') }}" class="text-sm text-gray-600 hover:text-gray-900">← Back to Groups</a>
    </div>

    <div class="bg-white shadow-sm rounded-lg">
        <div class="px-6 py-5 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Add New Group</h3>
            <p class="mt-1 text-sm text-gray-500">Configure a Telegram group for message forwarding</p>
        </div>

        <form action="{{ route('groups.store') }}" method="POST" class="p-6 space-y-6">
            @csrf

            <div>
                <label for="telegram_bot_id" class="block text-sm font-medium text-gray-700">Bot</label>
                <select id="telegram_bot_id" name="telegram_bot_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <option value="">Select Bot</option>
                    @foreach($bots as $bot)
                    <option value="{{ $bot->id }}" {{ old('telegram_bot_id') == $bot->id ? 'selected' : '' }}>
                        {{ $bot->name }}
                    </option>
                    @endforeach
                </select>
                @error('telegram_bot_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="group_name" class="block text-sm font-medium text-gray-700">Group Name</label>
                <input type="text" name="group_name" id="group_name" value="{{ old('group_name') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="e.g., Sales Team">
                @error('group_name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="group_chat_id" class="block text-sm font-medium text-gray-700">Group Chat ID</label>
                <input type="text" name="group_chat_id" id="group_chat_id" value="{{ old('group_chat_id') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm font-mono" placeholder="-1001234567890">
                <p class="mt-1 text-sm text-gray-500">Get this by adding your bot to the group and using <code class="text-xs bg-gray-100 px-1 py-0.5 rounded">@userinfobot</code></p>
                @error('group_chat_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="department" class="block text-sm font-medium text-gray-700">Department (Optional)</label>
                <input type="text" name="department" id="department" value="{{ old('department') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="e.g., Sales, Support, Marketing">
                @error('department')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                <label for="is_active" class="ml-2 block text-sm text-gray-900">Active</label>
            </div>

            <div class="rounded-md bg-blue-50 p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-blue-800">How to get Chat ID</h3>
                        <div class="mt-2 text-sm text-blue-700">
                            <ol class="list-decimal list-inside space-y-1">
                                <li>Add your bot to the Telegram group</li>
                                <li>Add @userinfobot to the same group</li>
                                <li>The bot will send the group's Chat ID</li>
                                <li>Copy and paste it here</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('groups.index') }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">Add Group</button>
            </div>
        </form>
    </div>
</div>
@endsection

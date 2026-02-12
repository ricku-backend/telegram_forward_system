@extends('layouts.app')

@section('title', 'Edit Group')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('groups.index') }}" class="text-sm text-gray-600 hover:text-gray-900">← Back to Groups</a>
    </div>

    <div class="bg-white shadow-sm rounded-lg">
        <div class="px-6 py-5 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Edit Group</h3>
        </div>

        <form action="{{ route('groups.update', $group) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="telegram_bot_id" class="block text-sm font-medium text-gray-700">Bot</label>
                <select id="telegram_bot_id" name="telegram_bot_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    @foreach($bots as $bot)
                    <option value="{{ $bot->id }}" {{ old('telegram_bot_id', $group->telegram_bot_id) == $bot->id ? 'selected' : '' }}>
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
                <input type="text" name="group_name" id="group_name" value="{{ old('group_name', $group->group_name) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                @error('group_name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="group_chat_id" class="block text-sm font-medium text-gray-700">Group Chat ID</label>
                <input type="text" name="group_chat_id" id="group_chat_id" value="{{ old('group_chat_id', $group->group_chat_id) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm font-mono">
                @error('group_chat_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="department" class="block text-sm font-medium text-gray-700">Department</label>
                <input type="text" name="department" id="department" value="{{ old('department', $group->department) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                @error('department')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $group->is_active) ? 'checked' : '' }} class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                <label for="is_active" class="ml-2 block text-sm text-gray-900">Active</label>
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('groups.index') }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">Update Group</button>
            </div>
        </form>
    </div>
</div>
@endsection

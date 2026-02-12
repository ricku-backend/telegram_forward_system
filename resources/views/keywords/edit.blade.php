@extends('layouts.app')

@section('title', 'Edit Keyword')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('keywords.index') }}" class="text-sm text-gray-600 hover:text-gray-900">← Back to Keywords</a>
    </div>

    <div class="bg-white shadow-sm rounded-lg">
        <div class="px-6 py-5 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Edit Keyword</h3>
        </div>

        <form action="{{ route('keywords.update', $keyword) }}" method="POST" class="p-6 space-y-6" x-data="keywordForm({{ $keyword->telegram_bot_id }}, {{ json_encode($keyword->target_group_ids) }})">
            @csrf
            @method('PUT')

            <div>
                <label for="telegram_bot_id" class="block text-sm font-medium text-gray-700">Bot</label>
                <select id="telegram_bot_id" name="telegram_bot_id" required @change="loadGroups($event.target.value)" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    @foreach($bots as $bot)
                    <option value="{{ $bot->id }}" {{ $keyword->telegram_bot_id == $bot->id ? 'selected' : '' }}>{{ $bot->name }}</option>
                    @endforeach
                </select>
                @error('telegram_bot_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="keyword" class="block text-sm font-medium text-gray-700">Keyword</label>
                <input type="text" name="keyword" id="keyword" value="{{ old('keyword', $keyword->keyword) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                @error('keyword')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Target Groups</label>
                <div x-show="groups.length > 0" class="space-y-2 max-h-48 overflow-y-auto border rounded-md p-3">
                    <template x-for="group in groups" :key="group.id">
                        <label class="flex items-center space-x-2 hover:bg-gray-50 p-2 rounded">
                            <input type="checkbox" name="target_group_ids[]" :value="group.id" :checked="selectedGroups.includes(group.id)" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="text-sm text-gray-900" x-text="group.group_name"></span>
                            <span class="text-xs text-gray-500" x-text="group.department ? '(' + group.department + ')' : ''"></span>
                        </label>
                    </template>
                </div>
                @error('target_group_ids')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ $keyword->is_active ? 'checked' : '' }} class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                <label for="is_active" class="ml-2 block text-sm text-gray-900">Active</label>
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('keywords.index') }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">Update Keyword</button>
            </div>
        </form>
    </div>
</div>

<script>
function keywordForm(botId, selectedGroupIds) {
    return {
        groups: [],
        selectedGroups: selectedGroupIds,
        init() {
            this.loadGroups(botId);
        },
        async loadGroups(botId) {
            if (!botId) {
                this.groups = [];
                return;
            }
            
            const response = await fetch(`/keywords/get-groups?bot_id=${botId}`);
            this.groups = await response.json();
        }
    }
}
</script>
@endsection

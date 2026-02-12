@extends('layouts.app')

@section('title', 'Schedule Message')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('scheduled.index') }}" class="text-sm text-gray-600 hover:text-gray-900">← Back to Scheduled</a>
    </div>

    <div class="bg-white shadow-sm rounded-lg">
        <div class="px-6 py-5 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Schedule Message</h3>
            <p class="mt-1 text-sm text-gray-500">Schedule a message to be sent at a specific time</p>
        </div>

        <form action="{{ route('scheduled.store') }}" method="POST" class="p-6 space-y-6" x-data="scheduledForm()">
            @csrf

            <div>
                <label for="telegram_bot_id" class="block text-sm font-medium text-gray-700">Bot</label>
                <select id="telegram_bot_id" name="telegram_bot_id" required @change="loadGroups($event.target.value)" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <option value="">Select Bot</option>
                    @foreach($bots as $bot)
                    <option value="{{ $bot->id }}">{{ $bot->name }}</option>
                    @endforeach
                </select>
                @error('telegram_bot_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="message_content" class="block text-sm font-medium text-gray-700">Message</label>
                <textarea name="message_content" id="message_content" rows="4" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Enter your message here...">{{ old('message_content') }}</textarea>
                @error('message_content')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Target Groups</label>
                <div x-show="groups.length === 0" class="text-sm text-gray-500 py-2">
                    Please select a bot first
                </div>
                <div x-show="groups.length > 0" class="space-y-2 max-h-48 overflow-y-auto border rounded-md p-3">
                    <template x-for="group in groups" :key="group.id">
                        <label class="flex items-center space-x-2 hover:bg-gray-50 p-2 rounded">
                            <input type="checkbox" name="target_group_ids[]" :value="group.id" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="text-sm text-gray-900" x-text="group.group_name"></span>
                        </label>
                    </template>
                </div>
                @error('target_group_ids')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="scheduled_at" class="block text-sm font-medium text-gray-700">Schedule Date & Time</label>
                <input type="datetime-local" name="scheduled_at" id="scheduled_at" value="{{ old('scheduled_at') }}" required min="{{ now()->format('Y-m-d\TH:i') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                @error('scheduled_at')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('scheduled.index') }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">Schedule Message</button>
            </div>
        </form>
    </div>
</div>

<script>
function scheduledForm() {
    return {
        groups: [],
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

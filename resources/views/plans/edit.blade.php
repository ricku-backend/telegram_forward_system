@extends('layouts.app')

@section('title', 'Edit Plan: ' . $plan->name)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Plan: {{ $plan->name }}</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Update features and limits. Changes apply to all subscriptions using this plan.</p>
    </div>

    @if($errors->any())
        <div class="mb-4 p-4 rounded-lg bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800">
            <ul class="text-sm text-red-700 dark:text-red-400 list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('plans.update', $plan) }}" method="POST">
        @csrf
        @method('PUT')
        @include('plans._form', ['plan' => $plan, 'featureGroups' => $featureGroups])
    </form>
</div>
@endsection
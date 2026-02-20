@extends('layouts.app')

@section('title', 'Create Plan')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Create Subscription Plan</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Configure what this plan allows. Features are auto-loaded from the registry.</p>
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

    <form action="{{ route('plans.store') }}" method="POST">
        @csrf
        @include('plans._form', ['featureGroups' => $featureGroups, 'defaults' => $defaults])
    </form>
</div>
@endsection
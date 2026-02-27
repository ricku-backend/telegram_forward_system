@extends('layouts.app')

@section('title', 'Create Company')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="mb-2">
        <a href="{{ route('companies.index') }}" class="inline-flex items-center text-sm font-semibold text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-200 transition-colors duration-200">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Companies
        </a>
    </div>

    <div class="bg-white/60 dark:bg-gray-800/40 backdrop-blur-xl border border-white/60 dark:border-gray-700/50 shadow-xl shadow-gray-200/20 dark:shadow-black/20 rounded-3xl overflow-hidden">
        <div class="px-8 py-6 border-b border-gray-100/50 dark:border-gray-700/50 bg-white/40 dark:bg-gray-900/40 backdrop-blur-md">
            <h3 class="text-2xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-blue-500 dark:from-purple-400 dark:to-blue-300 tracking-tight">
                Create New Company
            </h3>
            <p class="mt-1.5 text-sm font-medium text-gray-500 dark:text-gray-400">Add a new client company to the system</p>
        </div>

        <form action="{{ route('companies.store') }}" method="POST" class="p-8 space-y-8">
            @csrf

            <div>
                <label for="name" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Company Name</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required 
                       class="block w-full bg-white/50 dark:bg-gray-900/50 backdrop-blur-sm rounded-2xl border-gray-200 dark:border-gray-700 dark:text-white sm:text-sm focus:ring-2 focus:ring-purple-500/50 focus:border-purple-500 transition-all shadow-inner px-4 py-3" 
                       placeholder="e.g., Acme Corporation">
                @error('name')
                <p class="mt-2 text-sm font-medium text-red-500 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="slug" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Slug (Optional)</label>
                <input type="text" name="slug" id="slug" value="{{ old('slug') }}" 
                       class="block w-full bg-white/50 dark:bg-gray-900/50 backdrop-blur-sm rounded-2xl border-gray-200 dark:border-gray-700 dark:text-white sm:text-sm focus:ring-2 focus:ring-purple-500/50 focus:border-purple-500 transition-all shadow-inner px-4 py-3 font-mono text-sm" 
                       placeholder="acme-corporation">
                <p class="mt-2 text-xs font-semibold text-gray-500 dark:text-gray-400">Leave blank to auto-generate from company name</p>
                @error('slug')
                <p class="mt-2 text-sm font-medium text-red-500 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center bg-gray-50/50 dark:bg-gray-800/50 p-4 rounded-2xl border border-gray-100 dark:border-gray-700/50">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} 
                       class="h-5 w-5 rounded-md border-gray-300 dark:border-gray-600 text-purple-500 focus:ring-purple-500 dark:bg-gray-900 transition-all cursor-pointer">
                <label for="is_active" class="ml-3 block text-sm font-bold text-gray-700 dark:text-gray-300 cursor-pointer">
                    Set as Active Status
                </label>
            </div>

            <div class="flex items-center justify-end space-x-4 pt-4 border-t border-gray-100/50 dark:border-gray-700/50">
                <a href="{{ route('companies.index') }}" 
                   class="px-6 py-2.5 text-sm font-bold text-gray-600 dark:text-gray-300 bg-gray-100/50 dark:bg-gray-700/50 hover:bg-gray-200/80 dark:hover:bg-gray-600/80 rounded-2xl backdrop-blur-md transition-all duration-300">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-6 py-2.5 text-sm font-bold text-white bg-gradient-to-r from-purple-500 to-indigo-500 hover:from-purple-600 hover:to-indigo-600 rounded-2xl shadow-md shadow-purple-500/30 hover:shadow-lg hover:shadow-purple-500/50 transition-all duration-300">
                    Create Company
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('users.index') }}" class="text-sm text-gray-400 hover:text-gray-200">← Back to Users</a>
    </div>

    <div class="bg-white/5 shadow-sm rounded-lg">
        <div class="px-6 py-5 border-b border-white/10">
            <h3 class="text-lg leading-6 font-medium text-gray-200">Edit User</h3>
        </div>

        <form action="{{ route('users.update', $user) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-gray-300">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required class="mt-1 block w-full rounded-md border-white/10 shadow-sm focus:border-indigo-500 focus:ring-blue-500 sm:text-sm">
                @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-300">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required class="mt-1 block w-full rounded-md border-white/10 shadow-sm focus:border-indigo-500 focus:ring-blue-500 sm:text-sm">
                @error('email')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-300">Password (Leave blank to keep current)</label>
                <input type="password" name="password" id="password" class="mt-1 block w-full rounded-md border-white/10 shadow-sm focus:border-indigo-500 focus:ring-blue-500 sm:text-sm">
                @error('password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-300">Confirm Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="mt-1 block w-full rounded-md border-white/10 shadow-sm focus:border-indigo-500 focus:ring-blue-500 sm:text-sm">
            </div>

            <div>
                <label for="company_id" class="block text-sm font-medium text-gray-300">Company</label>
                <select id="company_id" name="company_id" class="mt-1 block w-full rounded-md border-white/10 shadow-sm focus:border-indigo-500 focus:ring-blue-500 sm:text-sm">
                    <option value="">No Company</option>
                    @foreach($companies as $company)
                    <option value="{{ $company->id }}" {{ old('company_id', $user->company_id) == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                    @endforeach
                </select>
                @error('company_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="role" class="block text-sm font-medium text-gray-300">Role</label>
                <select id="role" name="role" required class="mt-1 block w-full rounded-md border-white/10 shadow-sm focus:border-indigo-500 focus:ring-blue-500 sm:text-sm">
                    <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>User</option>
                    <option value="company_admin" {{ old('role', $user->role) == 'company_admin' ? 'selected' : '' }}>Company Admin</option>
                    @if(auth()->user()->isSuperAdmin())
                    <option value="super_admin" {{ old('role', $user->role) == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                    @endif
                </select>
                @error('role')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('users.index') }}" class="px-4 py-2 border border-white/10 rounded-md shadow-sm text-sm font-medium text-gray-300 bg-white/5 hover:bg-white/10">Cancel</a>
                <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">Update User</button>
            </div>
        </form>
    </div>
</div>
@endsection

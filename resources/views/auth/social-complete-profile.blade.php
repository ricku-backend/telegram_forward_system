<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center px-4 py-12" x-data="{ accountType: '{{ old('account_type', $user->role === 'company_admin' ? 'company_admin' : 'user') }}' }">
        <div class="w-full max-w-2xl">
            <div class="text-center mb-7">
                <div class="flex items-center justify-center mx-auto mb-4">
                    <x-site-logo size="lg" />
                </div>
                <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-500 via-blue-600 to-cyan-500 bg-clip-text text-transparent">
                    Complete Your Profile
                </h1>
                <p class="mt-2 text-sm text-gray-400 dark:text-gray-400">
                    Signed in with <span class="font-semibold text-blue-600 dark:text-blue-400">{{ ucfirst($primaryProvider) }}</span>. Add a few details to finish setup.
                </p>
            </div>

            <div class="glass-card p-7 sm:p-9">
                @if($errors->any())
                    <div class="mb-5 p-4 rounded-xl bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20">
                        <ul class="text-sm text-red-600 dark:text-red-400 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('auth.social.complete-profile.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-sm font-semibold text-gray-300 mb-2">Account Type</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="cursor-pointer rounded-xl border p-4 transition"
                                :class="accountType === 'user' ? 'border-blue-500 bg-blue-50 dark:bg-blue-500/10' : 'border-white/10 dark:dark:border-white/12'">
                                <input type="radio" name="account_type" value="user" x-model="accountType" class="sr-only">
                                <p class="text-sm font-semibold text-white">Individual User</p>
                                <p class="text-xs text-gray-400 dark:text-gray-400 mt-1">Use existing workspace/company access</p>
                            </label>
                            <label class="cursor-pointer rounded-xl border p-4 transition"
                                :class="accountType === 'company_admin' ? 'border-blue-500 bg-blue-50 dark:bg-blue-500/10' : 'border-white/10 dark:dark:border-white/12'">
                                <input type="radio" name="account_type" value="company_admin" x-model="accountType" class="sr-only">
                                <p class="text-sm font-semibold text-white">Company Admin</p>
                                <p class="text-xs text-gray-400 dark:text-gray-400 mt-1">Create and manage your company</p>
                            </label>
                        </div>
                    </div>

                    <div x-show="accountType === 'company_admin'" x-cloak>
                        <label for="company_name" class="block text-sm font-semibold text-gray-300 mb-1.5">Company Name</label>
                        <input id="company_name" name="company_name" type="text" value="{{ old('company_name', $user->company->name ?? '') }}" placeholder="Acme Corporation"
                            class="w-full px-4 py-3 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white text-sm focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-300 mb-1.5">Full Name</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required
                            class="w-full px-4 py-3 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white text-sm focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-300 mb-1.5">Email Address</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required
                            class="w-full px-4 py-3 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white text-sm focus:ring-2 focus:ring-blue-500">
                        <p class="mt-1 text-xs text-gray-400 dark:text-gray-400">You can change this if your social account did not provide a real email.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-sm font-semibold text-gray-300 mb-1.5">Set Password (Optional)</label>
                            <input id="password" name="password" type="password" autocomplete="new-password"
                                placeholder="Leave empty to keep social login only"
                                class="w-full px-4 py-3 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white text-sm focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-sm font-semibold text-gray-300 mb-1.5">Confirm Password</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                                class="w-full px-4 py-3 rounded-xl border border-white/10 dark:border-white/10 bg-white/5 dark:bg-white/5 text-white text-sm focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    @if($requiresAgreement)
                        <label class="flex items-start space-x-3 cursor-pointer">
                            <input type="checkbox" name="agree_terms" value="1" {{ old('agree_terms') ? 'checked' : '' }}
                                class="mt-1 h-4 w-4 rounded border-white/10 dark:border-white/10 text-blue-600 focus:ring-blue-500 bg-white/5 dark:bg-white/5">
                            <span class="text-sm text-gray-300 dark:text-gray-300">
                                I agree to the Terms & Conditions and Privacy Policy.
                            </span>
                        </label>
                    @endif

                    <button type="submit"
                        class="w-full px-6 py-3.5 rounded-xl bg-gradient-to-r from-blue-500 via-blue-600 to-cyan-500 text-white font-semibold shadow-lg shadow-blue-500/25 hover:-translate-y-0.5 transition-all">
                        Save and Continue
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>

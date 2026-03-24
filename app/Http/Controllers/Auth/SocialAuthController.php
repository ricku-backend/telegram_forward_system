<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\SiteSetting;
use App\Models\SocialAccount;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    protected array $providers = ['google', 'facebook', 'twitter'];

    public function showCompleteProfile(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if (!$this->needsProfileCompletion($user)) {
            return redirect()->route('dashboard');
        }

        $primaryProvider = optional($user->primarySocialAccount)->provider ?? $user->registered_via ?? 'social';

        return view('auth.social-complete-profile', [
            'user' => $user,
            'primaryProvider' => $primaryProvider,
            'requiresAgreement' => SiteSetting::get('legal_require_agreement', '1') === '1',
        ]);
    }

    public function completeProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $rules = [
            'account_type' => ['required', 'in:user,company_admin'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ];

        if ($request->input('account_type') === 'company_admin') {
            $rules['company_name'] = ['required', 'string', 'max:255'];
        }

        if (SiteSetting::get('legal_require_agreement', '1') === '1') {
            $rules['agree_terms'] = ['required', 'accepted'];
        }

        $validated = $request->validate($rules, [
            'agree_terms.required' => 'You must agree to Terms & Conditions and Privacy Policy.',
        ]);

        $role = $validated['account_type'];
        $companyId = $user->company_id;

        if ($role === 'company_admin') {
            if ($user->company) {
                $user->company->update(['name' => $validated['company_name']]);
                $companyId = $user->company->id;
            } else {
                $baseSlug = Str::slug($validated['company_name']);
                $slug = $baseSlug;
                $counter = 1;

                while (Company::where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' . $counter;
                    $counter++;
                }

                $company = Company::create([
                    'name' => $validated['company_name'],
                    'slug' => $slug,
                    'is_active' => true,
                ]);

                $companyId = $company->id;
            }
        }

        $updateData = [
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'role' => $role,
            'company_id' => $companyId,
            'agreed_to_terms_at' => $request->boolean('agree_terms') ? ($user->agreed_to_terms_at ?? now()) : $user->agreed_to_terms_at,
            'profile_completed_at' => now(),
            'last_login_via' => $user->registered_via ?: 'social',
        ];

        if (filled($validated['password'] ?? null)) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        $spatieRole = $role === 'company_admin' ? 'company_admin' : 'user';
        if (\Spatie\Permission\Models\Role::where('name', $spatieRole)->exists()) {
            $user->syncRoles([$spatieRole]);
        }

        return $this->completeSocialLogin($user, $request, $user->registered_via ?: 'social');
    }

    public function redirect(string $provider): RedirectResponse
    {
        if (!in_array($provider, $this->providers, true)) {
            abort(404, 'Provider not supported.');
        }

        if (!$this->isProviderEnabled($provider)) {
            return redirect()->route('login')->with('error', 'This login method is disabled.');
        }

        if (!$this->isProviderConfigured($provider)) {
            return redirect()->route('login')->with('error', ucfirst($provider) . ' login is not configured.');
        }

        $this->configureProvider($provider);

        return Socialite::driver($provider)->redirect();
    }

    public function callback(string $provider): RedirectResponse
    {
        if (!in_array($provider, $this->providers, true)) {
            abort(404, 'Provider not supported.');
        }

        if (!$this->isProviderEnabled($provider) || !$this->isProviderConfigured($provider)) {
            return redirect()->route('login')->with('error', 'This login method is disabled.');
        }

        $this->configureProvider($provider);

        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')->with('error', 'Unable to authenticate with ' . ucfirst($provider) . '. Please try again.');
        }

        $account = SocialAccount::where('provider', $provider)
            ->where('provider_id', (string) $socialUser->getId())
            ->first();

        if ($account) {
            $user = $account->user;
        } else {
            $email = $socialUser->getEmail();
            $user = $email ? User::where('email', $email)->first() : null;

            if (!$user) {
                $user = User::create([
                    'name' => $socialUser->getName() ?: $socialUser->getNickname() ?: ucfirst($provider) . ' User',
                    'email' => $email ?: $this->fallbackEmail($provider, (string) $socialUser->getId()),
                    'password' => Hash::make(Str::random(32)),
                    'email_verified_at' => now(),
                    'role' => 'user',
                    'registered_via' => $provider,
                    'last_login_via' => $provider,
                    'profile_completed_at' => null,
                ]);
            } elseif (!$user->registered_via) {
                $user->update(['registered_via' => $provider]);
            }

            $account = new SocialAccount([
                'provider' => $provider,
                'provider_id' => (string) $socialUser->getId(),
            ]);
            $account->user()->associate($user);
        }

        $avatar = $socialUser->getAvatar();

        $account->fill([
            'provider_token' => $socialUser->token,
            'provider_refresh_token' => $socialUser->refreshToken,
            'provider_avatar' => $avatar,
            'provider_username' => $socialUser->getNickname(),
            'provider_name' => $socialUser->getName(),
            'provider_email' => $socialUser->getEmail(),
        ]);
        $account->save();

        if ($avatar) {
            if (!filled($user->avatar) || str_ends_with(strtolower((string) $user->email), '@social.local')) {
                $user->avatar = $avatar;
            }
            $user->save();
        }

        $user->forceFill(['last_login_via' => $provider])->save();

        if ($this->needsProfileCompletion($user)) {
            Auth::login($user, true);
            request()->session()->put('social_login', true);
            return redirect()->route('auth.social.complete-profile');
        }

        return $this->completeSocialLogin($user, request(), $provider);
    }

    public function telegramCallback(Request $request): RedirectResponse
    {
        if (!settings('telegram_login_enabled', false)) {
            return redirect()->route('login')->with('error', 'This login method is disabled.');
        }

        $botToken = (string) SiteSetting::get('telegram_bot_token', '');
        if ($botToken === '') {
            return redirect()->route('login')->with('error', 'Telegram login is not configured.');
        }

        $payload = collect($request->except('hash'))
            ->filter()
            ->map(fn ($v, $k) => $k . '=' . $v)
            ->sort()
            ->implode("\n");

        $secretKey = hash('sha256', $botToken, true);
        $valid = hash_equals(hash_hmac('sha256', $payload, $secretKey), (string) $request->input('hash', ''));

        $authDate = (int) $request->input('auth_date', 0);
        if (!$valid || $authDate === 0 || (time() - $authDate) > 86400) {
            return redirect()->route('login')->with('error', 'Invalid Telegram authentication.');
        }

        $providerId = (string) $request->input('id');
        $username = (string) $request->input('username', '');
        $firstName = (string) $request->input('first_name', '');
        $lastName = (string) $request->input('last_name', '');
        $photoUrl = (string) $request->input('photo_url', '');

        $account = SocialAccount::where('provider', 'telegram')
            ->where('provider_id', $providerId)
            ->first();

        if ($account) {
            $user = $account->user;
        } else {
            $email = $this->fallbackEmail('telegram', $providerId);
            $user = User::where('email', $email)->first();

            if (!$user) {
                $name = trim($firstName . ' ' . $lastName);
                $user = User::create([
                    'name' => $name !== '' ? $name : ($username !== '' ? $username : 'Telegram User'),
                    'email' => $email,
                    'password' => Hash::make(Str::random(32)),
                    'email_verified_at' => now(),
                    'role' => 'user',
                    'registered_via' => 'telegram',
                    'last_login_via' => 'telegram',
                    'profile_completed_at' => null,
                ]);
            } elseif (!$user->registered_via) {
                $user->update(['registered_via' => 'telegram']);
            }

            $account = new SocialAccount([
                'provider' => 'telegram',
                'provider_id' => $providerId,
            ]);
            $account->user()->associate($user);
        }

        $account->fill([
            'provider_avatar' => $photoUrl !== '' ? $photoUrl : null,
            'provider_username' => $username !== '' ? $username : null,
            'provider_name' => trim($firstName . ' ' . $lastName),
            'provider_email' => $user->email,
        ]);
        $account->save();

        if ($photoUrl !== '' && (!filled($user->avatar) || str_ends_with(strtolower((string) $user->email), '@social.local'))) {
            $user->avatar = $photoUrl;
            $user->save();
        }

        $user->forceFill(['last_login_via' => 'telegram'])->save();

        if ($this->needsProfileCompletion($user)) {
            Auth::login($user, true);
            $request->session()->put('social_login', true);
            return redirect()->route('auth.social.complete-profile');
        }

        return $this->completeSocialLogin($user, $request, 'telegram');
    }

    protected function completeSocialLogin(User $user, Request $request, string $loginVia = 'social'): RedirectResponse
    {
        $user->forceFill(['last_login_via' => $loginVia])->save();

        Auth::login($user, true);

        $request->session()->put('social_login', true);
        $request->session()->forget('two_factor_confirmed');

        if (!$user->hasTwoFactorEnabled()) {
            return redirect()->route('profile.edit')
                ->with('force_2fa_warning', 'You must enable Google Authenticator before using the app.');
        }

        $request->session()->put('2fa:user:id', $user->id);
        $request->session()->put('2fa:remember', true);

        Auth::guard('web')->logout();
        $request->session()->regenerate();

        return redirect()->route('two-factor.challenge');
    }

    protected function needsProfileCompletion(User $user): bool
    {
        $requiresAgreement = SiteSetting::get('legal_require_agreement', '1') === '1';

        if (str_ends_with(strtolower((string) $user->email), '@social.local')) {
            return true;
        }

        if ($requiresAgreement && !$user->agreed_to_terms_at) {
            return true;
        }

        return !$user->profile_completed_at;
    }

    protected function configureProvider(string $provider): void
    {
        $config = match ($provider) {
            'google' => [
                'client_id' => SiteSetting::get('google_client_id'),
                'client_secret' => SiteSetting::get('google_client_secret'),
                'redirect' => config('app.url') . '/auth/google/callback',
            ],
            'facebook' => [
                'client_id' => SiteSetting::get('facebook_client_id'),
                'client_secret' => SiteSetting::get('facebook_client_secret'),
                'redirect' => config('app.url') . '/auth/facebook/callback',
            ],
            'twitter' => [
                'client_id' => SiteSetting::get('twitter_client_id'),
                'client_secret' => SiteSetting::get('twitter_client_secret'),
                'redirect' => config('app.url') . '/auth/twitter/callback',
                'oauth' => 2,
            ],
            default => [],
        };

        config(["services.{$provider}" => $config]);
    }

    protected function isProviderEnabled(string $provider): bool
    {
        return settings($provider . '_login_enabled', false);
    }

    protected function isProviderConfigured(string $provider): bool
    {
        return match ($provider) {
            'google' => filled(SiteSetting::get('google_client_id')) && filled(SiteSetting::get('google_client_secret')),
            'facebook' => filled(SiteSetting::get('facebook_client_id')) && filled(SiteSetting::get('facebook_client_secret')),
            'twitter' => filled(SiteSetting::get('twitter_client_id')) && filled(SiteSetting::get('twitter_client_secret')),
            default => false,
        };
    }

    protected function fallbackEmail(string $provider, string $providerId): string
    {
        return $provider . '_' . $providerId . '@social.local';
    }
}

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\SiteSetting;
use App\Services\TurnstileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        if (settings('turnstile_enabled', false)) {
            $token = (string) $request->input('cf-turnstile-response', '');
            $turnstile = app(TurnstileService::class);

            if (!filled(SiteSetting::get('turnstile_secret_key')) || !$turnstile->verify($token)) {
                return back()
                    ->withErrors(['captcha' => 'CAPTCHA verification failed. Please try again.'])
                    ->withInput($request->only('email', 'remember'));
            }
        }

        $request->authenticate();

        $user = Auth::user();
        $user->forceFill(['last_login_via' => 'email'])->save();

        // Check if user has 2FA enabled
        if ($user->hasTwoFactorEnabled()) {
            // Store user ID in session and log them out temporarily
            $request->session()->put('2fa:user:id', $user->id);
            $request->session()->put('2fa:remember', $request->boolean('remember'));

            Auth::guard('web')->logout();

            // Don't invalidate session — we need the 2FA data
            $request->session()->regenerate();

            return redirect()->route('two-factor.challenge');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
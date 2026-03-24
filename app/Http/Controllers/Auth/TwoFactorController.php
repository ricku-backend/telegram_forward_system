<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorController extends Controller
{
    protected Google2FA $google2fa;

    public function __construct()
    {
        $this->google2fa = new Google2FA();
    }

    /**
     * Show the 2FA challenge page (after login).
     */
    public function challenge(Request $request)
    {
        if (!$request->session()->has('2fa:user:id')) {
            return redirect()->route('login');
        }

        return view('auth.two-factor-challenge');
    }

    /**
     * Verify the 2FA code during login.
     */
    public function verifyChallenge(Request $request)
    {
        $request->validate([
            'code' => 'nullable|string',
            'recovery_code' => 'nullable|string',
        ]);

        $userId = $request->session()->get('2fa:user:id');
        $remember = $request->session()->get('2fa:remember', false);

        if (!$userId) {
            return redirect()->route('login');
        }

        $user = \App\Models\User::findOrFail($userId);

        // Try OTP code first
        if ($request->filled('code')) {
            $valid = $this->google2fa->verifyKey(
                decrypt($user->two_factor_secret),
                $request->code
            );

            if (!$valid) {
                return back()->withErrors(['code' => 'The two-factor authentication code is invalid.']);
            }
        }
        // Try recovery code
        elseif ($request->filled('recovery_code')) {
            $recoveryCodes = $user->getRecoveryCodes();

            if (!in_array($request->recovery_code, $recoveryCodes)) {
                return back()->withErrors(['recovery_code' => 'The recovery code is invalid.']);
            }

            // Remove used recovery code
            $user->replaceRecoveryCode($request->recovery_code);
        } else {
            return back()->withErrors(['code' => 'Please provide a two-factor authentication code or recovery code.']);
        }

        // Clear 2FA session data
        $request->session()->forget(['2fa:user:id', '2fa:remember']);

        // Log the user in
        auth()->login($user, $remember);

        if ($request->session()->get('social_login')) {
            $request->session()->put('two_factor_confirmed', true);
            $request->session()->forget('social_login');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Enable 2FA — Step 1: Generate secret and show QR code.
     */
    public function enable(Request $request)
    {
        $user = $request->user();

        if ($user->hasTwoFactorEnabled()) {
            return back()->with('error', 'Two-factor authentication is already enabled.');
        }

        // Generate new secret
        $secret = $this->google2fa->generateSecretKey();

        // Store secret (not confirmed yet)
        $user->two_factor_secret = encrypt($secret);
        $user->two_factor_confirmed_at = null;
        $user->save();

        // Generate QR code URL
        $qrCodeUrl = $this->google2fa->getQRCodeUrl(
            config('app.name', 'ONEBOT'),
            $user->email,
            $secret
        );

        // Generate recovery codes
        $recoveryCodes = $this->generateRecoveryCodes();
        $user->setRecoveryCodes($recoveryCodes);

        return back()->with([
            '2fa_setup' => true,
            '2fa_secret' => $secret,
            '2fa_qr_url' => $qrCodeUrl,
            '2fa_recovery_codes' => $recoveryCodes,
        ]);
    }

    /**
     * Confirm 2FA — Step 2: Verify the code to confirm setup.
     */
    public function confirm(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $user = $request->user();

        if (!$user->two_factor_secret) {
            return back()->with('error', 'Please enable two-factor authentication first.');
        }

        $valid = $this->google2fa->verifyKey(
            decrypt($user->two_factor_secret),
            $request->code
        );

        if (!$valid) {
            return back()->withErrors(['code' => 'The code is invalid. Please try again.']);
        }

        $user->two_factor_confirmed_at = now();
        $user->save();

        if ($request->session()->get('social_login')) {
            $request->session()->put('two_factor_confirmed', true);
            $request->session()->forget('social_login');
        }

        return back()->with('success', 'Two-factor authentication has been enabled successfully.');
    }

    /**
     * Disable 2FA.
     */
    public function disable(Request $request)
    {
        $request->validate([
            'password' => 'required|current_password',
        ]);

        $user = $request->user();

        $user->two_factor_secret = null;
        $user->two_factor_recovery_codes = null;
        $user->two_factor_confirmed_at = null;
        $user->save();

        return back()->with('success', 'Two-factor authentication has been disabled.');
    }

    /**
     * Show recovery codes.
     */
    public function showRecoveryCodes(Request $request)
    {
        $request->validate([
            'password' => 'required|current_password',
        ]);

        $user = $request->user();

        if (!$user->hasTwoFactorEnabled()) {
            return back()->with('error', 'Two-factor authentication is not enabled.');
        }

        return back()->with('2fa_recovery_codes', $user->getRecoveryCodes());
    }

    /**
     * Regenerate recovery codes.
     */
    public function regenerateRecoveryCodes(Request $request)
    {
        $request->validate([
            'password' => 'required|current_password',
        ]);

        $user = $request->user();

        if (!$user->hasTwoFactorEnabled()) {
            return back()->with('error', 'Two-factor authentication is not enabled.');
        }

        $codes = $this->generateRecoveryCodes();
        $user->setRecoveryCodes($codes);

        return back()->with([
            'success' => 'Recovery codes have been regenerated.',
            '2fa_recovery_codes' => $codes,
        ]);
    }

    /**
     * Generate 8 random recovery codes.
     */
    protected function generateRecoveryCodes(): array
    {
        $codes = [];
        for ($i = 0; $i < 8; $i++) {
            $codes[] = Str::random(10) . '-' . Str::random(10);
        }
        return $codes;
    }
}
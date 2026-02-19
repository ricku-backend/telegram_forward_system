<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorPasswordResetController extends Controller
{
    protected Google2FA $google2fa;

    public function __construct()
    {
        $this->google2fa = new Google2FA();
    }

    /**
     * Show the 2FA password reset — Step 1: Verify identity.
     */
    public function create()
    {
        return view('auth.two-factor-reset');
    }

    /**
     * Verify email + 2FA code, then allow password reset.
     */
    public function verify(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'code' => ['required', 'string'],
        ]);

        $user = User::where('email', $request->email)->first();

        // Don't reveal if user exists or has 2FA
        if (!$user || !$user->hasTwoFactorEnabled()) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'We could not verify your identity. Please check your email and 2FA code.']);
        }

        // Try OTP code
        $valid = false;

        if (strlen($request->code) === 6 && ctype_digit($request->code)) {
            // It's a 6-digit OTP code
            $valid = $this->google2fa->verifyKey(
                decrypt($user->two_factor_secret),
                $request->code
            );
        } else {
            // It's a recovery code
            $recoveryCodes = $user->getRecoveryCodes();
            if (in_array($request->code, $recoveryCodes)) {
                $valid = true;
                $user->replaceRecoveryCode($request->code);
            }
        }

        if (!$valid) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['code' => 'The authentication code is invalid.']);
        }

        // Generate a temporary signed token
        $token = Str::random(64);

        // Store in session (expires with session)
        $request->session()->put('2fa_password_reset', [
            'user_id' => $user->id,
            'token' => $token,
            'verified_at' => now()->timestamp,
        ]);

        return redirect()->route('password.2fa.new-password');
    }

    /**
     * Show the new password form — Step 2: Set new password.
     */
    public function showNewPasswordForm(Request $request)
    {
        $resetData = $request->session()->get('2fa_password_reset');

        if (!$resetData || !isset($resetData['verified_at'])) {
            return redirect()->route('password.2fa.request')
                ->with('error', 'Please verify your identity first.');
        }

        // Token expires after 10 minutes
        if (now()->timestamp - $resetData['verified_at'] > 600) {
            $request->session()->forget('2fa_password_reset');
            return redirect()->route('password.2fa.request')
                ->with('error', 'Your verification has expired. Please try again.');
        }

        $user = User::find($resetData['user_id']);

        if (!$user) {
            $request->session()->forget('2fa_password_reset');
            return redirect()->route('password.2fa.request');
        }

        return view('auth.two-factor-new-password', [
            'email' => $user->email,
        ]);
    }

    /**
     * Set the new password — Step 3: Save.
     */
    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $resetData = $request->session()->get('2fa_password_reset');

        if (!$resetData || !isset($resetData['verified_at'])) {
            return redirect()->route('password.2fa.request')
                ->with('error', 'Please verify your identity first.');
        }

        // Token expires after 10 minutes
        if (now()->timestamp - $resetData['verified_at'] > 600) {
            $request->session()->forget('2fa_password_reset');
            return redirect()->route('password.2fa.request')
                ->with('error', 'Your verification has expired. Please try again.');
        }

        $user = User::find($resetData['user_id']);

        if (!$user) {
            $request->session()->forget('2fa_password_reset');
            return redirect()->route('password.2fa.request');
        }

        // Update password
        $user->forceFill([
            'password' => Hash::make($request->password),
            'remember_token' => Str::random(60),
        ])->save();

        // Clear session data
        $request->session()->forget('2fa_password_reset');

        return redirect()->route('login')
            ->with('status', 'Your password has been reset successfully. Please sign in.');
    }
}
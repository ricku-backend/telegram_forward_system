<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnforceTwoFactorAfterSocialLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !$request->session()->get('social_login')) {
            return $next($request);
        }

        if ($request->routeIs('two-factor.*', 'logout', 'profile.*', 'verification.*')) {
            return $next($request);
        }

        if (!$user->hasTwoFactorEnabled()) {
            return redirect()->route('profile.edit')
                ->with('force_2fa_warning', 'You must enable Google Authenticator before using the app.');
        }

        if (!$request->session()->get('two_factor_confirmed')) {
            $request->session()->put('2fa:user:id', $user->id);
            $request->session()->put('2fa:remember', true);

            Auth::guard('web')->logout();
            $request->session()->regenerate();

            return redirect()->route('two-factor.challenge');
        }

        return $next($request);
    }
}

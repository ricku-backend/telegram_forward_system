<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Subscription;
use Symfony\Component\HttpFoundation\Response;

class FreeTrialOfferMiddleware
{
    /**
     * Check if the user should see the free trial offer popup.
     * Shows on dashboard for users who:
     * - Are NOT super admins
     * - Have no active subscription (never subscribed or expired)
     * - Haven't dismissed the popup in this session
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && !$user->isSuperAdmin()) {
            $hasActiveSubscription = false;
            $hasEverHadSubscription = false;
            $hasUsedTrial = false;

            if ($user->company_id) {
                $hasActiveSubscription = Subscription::where('company_id', $user->company_id)
                    ->active()
                    ->exists();

                $hasEverHadSubscription = Subscription::where('company_id', $user->company_id)
                    ->exists();

                $hasUsedTrial = Subscription::where('company_id', $user->company_id)
                    ->where(function ($q) {
                        $q->where('status', 'trialing')
                          ->orWhereNotNull('trial_ends_at');
                    })
                    ->exists();
            }

            // Show trial offer if user has no active subscription and hasn't used trial
            $showTrialOffer = !$hasActiveSubscription && !$hasUsedTrial;

            // Allow user to dismiss via session
            if ($request->session()->get('trial_offer_dismissed')) {
                $showTrialOffer = false;
            }

            view()->share('showFreeTrialOffer', $showTrialOffer);
            view()->share('hasActiveSubscription', $hasActiveSubscription);
            view()->share('hasEverHadSubscription', $hasEverHadSubscription);
        } else {
            view()->share('showFreeTrialOffer', false);
            view()->share('hasActiveSubscription', true);
            view()->share('hasEverHadSubscription', true);
        }

        return $next($request);
    }
}
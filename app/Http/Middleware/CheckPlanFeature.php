<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\FeatureRegistry;

class CheckPlanFeature
{
    /**
     * Check if the user's subscription plan allows access to a feature.
     *
     * Usage in routes:
     *   ->middleware('plan.feature:can_schedule_messages')   // boolean feature
     *   ->middleware('plan.feature:max_bots')                // limit feature (just checks > 0)
     */
    public function handle(Request $request, Closure $next, string $featureKey)
    {
        $user = $request->user();

        // Super admins bypass all plan restrictions
        if ($user && $user->isSuperAdmin()) {
            return $next($request);
        }

        // Get the feature value from the user's company subscription
        $value = $this->getFeatureValue($user, $featureKey);
        $meta = FeatureRegistry::get($featureKey);

        if (!$meta) {
            // Unknown feature key — allow by default (don't block on misconfiguration)
            return $next($request);
        }

        if ($meta['type'] === 'boolean' && !$value) {
            return $this->denyAccess($request, $meta['label']);
        }

        if ($meta['type'] === 'limit' && $value === 0) {
            return $this->denyAccess($request, $meta['label']);
        }

        return $next($request);
    }

    /**
     * Get the feature value from the user's active subscription plan.
     */
    protected function getFeatureValue($user, string $featureKey): mixed
    {
        if (!$user || !$user->company_id) {
            // No company — use defaults (free tier)
            return FeatureRegistry::default($featureKey);
        }

        $company = $user->company;
        if (!$company) {
            return FeatureRegistry::default($featureKey);
        }

        // Get active subscription
        $subscription = $company->subscriptions()
            ->where('status', 'active')
            ->latest()
            ->first();

        if (!$subscription || !$subscription->plan) {
            return FeatureRegistry::default($featureKey);
        }

        $features = $subscription->plan->features ?? [];
        return $features[$featureKey] ?? FeatureRegistry::default($featureKey);
    }

    /**
     * Return a deny response.
     */
    protected function denyAccess(Request $request, string $featureLabel)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Your plan does not include: {$featureLabel}. Please upgrade your plan.",
            ], 403);
        }

        return redirect()->back()->with('error',
            "Your plan does not include: {$featureLabel}. Please upgrade your plan."
        );
    }
}
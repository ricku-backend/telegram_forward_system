<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\FeatureRegistry;
use App\Models\TelegramBot;

class CheckPlanLimit
{
    /**
     * Check if the user has reached their plan's limit for a resource.
     *
     * Usage: ->middleware('plan.limit:max_bots')
     */
    public function handle(Request $request, Closure $next, string $featureKey)
    {
        $user = $request->user();

        // Super admins bypass all limits
        if ($user && $user->isSuperAdmin()) {
            return $next($request);
        }

        $limit = $this->getFeatureValue($user, $featureKey);
        $meta = FeatureRegistry::get($featureKey);

        if (!$meta || $meta['type'] !== 'limit') {
            return $next($request);
        }

        // -1 means unlimited
        if ($limit === -1) {
            return $next($request);
        }

        // Get current count based on the feature key
        $currentCount = $this->getCurrentCount($user, $featureKey);

        if ($currentCount >= $limit) {
            $label = $meta['label'] ?? $featureKey;

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => "You've reached the limit for {$label} ({$limit}). Please upgrade your plan.",
                ], 403);
            }

            return redirect()->back()->with('error',
                "You've reached the limit for {$label} ({$limit}). Please upgrade your plan."
            );
        }

        return $next($request);
    }

    /**
     * Get the feature value from the user's active subscription plan.
     */
    protected function getFeatureValue($user, string $featureKey): mixed
    {
        if (!$user || !$user->company_id) {
            return FeatureRegistry::default($featureKey);
        }

        $company = $user->company;
        if (!$company) {
            return FeatureRegistry::default($featureKey);
        }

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
     * Get the current count of a resource for the user's company.
     */
    protected function getCurrentCount($user, string $featureKey): int
    {
        if (!$user || !$user->company_id) {
            return 0;
        }

        return match ($featureKey) {
            'max_bots' => TelegramBot::where('company_id', $user->company_id)->count(),
            default => 0,
        };
    }
}
<?php

namespace App\Traits;

use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Services\FeatureRegistry;

trait HasSubscription
{
    /**
     * Get the active subscription for this user's company.
     */
    public function activeSubscription(): ?Subscription
    {
        if (!$this->company_id) {
            return null;
        }

        return Subscription::where('company_id', $this->company_id)
            ->with('plan')
            ->active()
            ->latest('created_at')
            ->first();
    }

    /**
     * Get the current plan (or null if no active subscription = free).
     */
    public function currentPlan(): ?SubscriptionPlan
    {
        $sub = $this->activeSubscription();
        return $sub?->plan;
    }

    /**
     * Get a feature value from the user's current plan.
     * Falls back to FeatureRegistry defaults (free tier) if no plan.
     */
    public function planFeature(string $key): mixed
    {
        // Super admins bypass all limits
        if ($this->isSuperAdmin()) {
            $def = FeatureRegistry::get($key);
            if ($def) {
                return $def['type'] === 'boolean' ? true : -1; // unlimited
            }
            return true;
        }

        $plan = $this->currentPlan();

        if ($plan) {
            return $plan->feature($key);
        }

        // No plan = free tier defaults
        $def = FeatureRegistry::get($key);
        return $def ? $def['default'] : null;
    }

    /**
     * Check if a boolean feature is enabled for this user.
     */
    public function canUseFeature(string $key): bool
    {
        return (bool) $this->planFeature($key);
    }

    /**
     * Get a limit value for this user. -1 = unlimited.
     */
    public function featureLimit(string $key): int
    {
        return (int) $this->planFeature($key);
    }

    /**
     * Check if the user has reached a specific limit.
     * 
     * Usage: $user->hasReachedLimit('max_bots', TelegramBot::where(...)->count())
     */
    public function hasReachedLimit(string $key, int $currentCount): bool
    {
        $limit = $this->featureLimit($key);

        // -1 means unlimited
        if ($limit === -1) {
            return false;
        }

        return $currentCount >= $limit;
    }

    /**
     * Get the user's plan name for display.
     */
    public function getPlanNameAttribute(): string
    {
        if ($this->isSuperAdmin()) {
            return 'Super Admin';
        }

        $plan = $this->currentPlan();
        return $plan ? $plan->name : 'Free';
    }
}
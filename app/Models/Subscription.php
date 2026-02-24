<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'plan_id',
        'billing_months',
        'status',
        'is_trial',
        'trial_ends_at',
        'starts_at',
        'ends_at',
        'cancelled_at',
    ];

    protected $casts = [
        'billing_months' => 'integer',
        'is_trial'       => 'boolean',
        'trial_ends_at'  => 'datetime',
        'starts_at'      => 'datetime',
        'ends_at'        => 'datetime',
        'cancelled_at'   => 'datetime',
    ];

    // ──────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function plan()
    {
        return $this->belongsTo(SubscriptionPlan::class, 'plan_id');
    }

    // ──────────────────────────────────────
    // Status Checks
    // ──────────────────────────────────────

    /**
     * Is the subscription currently providing access?
     * Active = status 'active' and not expired
     * OR status 'cancelled' but ends_at is still in the future (grace period)
     */
    public function isActive(): bool
    {
        if ($this->status === 'active') {
            return !$this->ends_at || $this->ends_at->isFuture();
        }

        // Cancelled but still within the paid period
        if ($this->status === 'cancelled' && $this->ends_at && $this->ends_at->isFuture()) {
            return true;
        }

        if ($this->status === 'trialing') {
            return $this->trial_ends_at && $this->trial_ends_at->isFuture();
        }

        return false;
    }

    /**
     * Has the user cancelled but still has access?
     */
    public function isCancelledButActive(): bool
    {
        return $this->status === 'cancelled'
            && $this->ends_at
            && $this->ends_at->isFuture();
    }

    public function isTrialing(): bool
    {
        return $this->status === 'trialing'
            && $this->trial_ends_at
            && $this->trial_ends_at->isFuture();
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    public function isExpired(): bool
    {
        if ($this->status === 'expired') return true;
        if ($this->status === 'cancelled' && $this->ends_at && $this->ends_at->isPast()) return true;
        if ($this->ends_at && $this->ends_at->isPast()) return true;
        if ($this->status === 'trialing' && $this->trial_ends_at && $this->trial_ends_at->isPast()) return true;
        return false;
    }

    // ──────────────────────────────────────
    // Display
    // ──────────────────────────────────────

    public function getBillingCycleLabelAttribute(): string
    {
        return SubscriptionPlan::billingCycleLabel($this->billing_months ?? 1);
    }

    public function getStatusBadgeAttribute(): array
    {
        if ($this->isCancelledButActive()) {
            return [
                'bg' => 'bg-orange-100 dark:bg-orange-500/15',
                'text' => 'text-orange-700 dark:text-orange-400',
                'label' => 'Cancels ' . $this->ends_at->format('M d'),
            ];
        }
        if ($this->isActive() && !$this->isTrialing()) {
            return ['bg' => 'bg-green-100 dark:bg-green-500/15', 'text' => 'text-green-700 dark:text-green-400', 'label' => 'Active'];
        }
        if ($this->isTrialing()) {
            return ['bg' => 'bg-blue-100 dark:bg-blue-500/15', 'text' => 'text-blue-700 dark:text-blue-400', 'label' => 'Trial'];
        }
        if ($this->isCancelled()) {
            return ['bg' => 'bg-amber-100 dark:bg-amber-500/15', 'text' => 'text-amber-700 dark:text-amber-400', 'label' => 'Cancelled'];
        }
        return ['bg' => 'bg-red-100 dark:bg-red-500/15', 'text' => 'text-red-700 dark:text-red-400', 'label' => 'Expired'];
    }

    // ──────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────

    public static function calculateEndsAt(int $billingMonths): ?\Carbon\Carbon
    {
        if ($billingMonths <= 0) return null;
        return now()->addMonths($billingMonths);
    }

    // ──────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────

    /**
     * Subscriptions that are currently providing access.
     * Includes active + cancelled-but-not-yet-expired.
     */
    public function scopeActive($query)
    {
        return $query->where(function ($q) {
            // Truly active
            $q->where(function ($sub) {
                $sub->where('status', 'active')
                    ->where(function ($s) {
                        $s->whereNull('ends_at')->orWhere('ends_at', '>', now());
                    });
            })
            // Cancelled but still within grace period
            ->orWhere(function ($sub) {
                $sub->where('status', 'cancelled')
                    ->whereNotNull('ends_at')
                    ->where('ends_at', '>', now());
            })
            // Trialing
            ->orWhere(function ($sub) {
                $sub->where('status', 'trialing')
                    ->where('trial_ends_at', '>', now());
            });
        });
    }
}
<?php

namespace App\Models;

use App\Services\FeatureRegistry;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'prices',
        'billing_period',
        'currency',
        'features',
        'is_custom',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'features'  => 'array',
        'prices'    => 'array',
        'price'     => 'decimal:2',
        'is_custom' => 'boolean',
        'is_active' => 'boolean',
    ];

    // ──────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class, 'plan_id');
    }

    // ──────────────────────────────────────
    // Multi-Pricing Helpers
    // ──────────────────────────────────────

    /**
     * Get available billing cycles for this plan.
     * Returns array of months => price.
     * Always includes the base price as 1-month if prices is empty.
     */
    public function getAvailablePrices(): array
    {
        $prices = $this->prices;

        if (!empty($prices) && is_array($prices)) {
            // Sort by months
            ksort($prices);
            return $prices;
        }

        // Fallback: just the base monthly price
        if ($this->price > 0) {
            return ['1' => (float) $this->price];
        }

        // Free plan
        return ['1' => 0];
    }

    /**
     * Get the price for a specific billing cycle (in months).
     */
    public function getPriceForMonths(int $months): float
    {
        $prices = $this->getAvailablePrices();
        return (float) ($prices[(string) $months] ?? $prices['1'] ?? $this->price ?? 0);
    }

    /**
     * Get monthly equivalent price for a billing cycle.
     */
    public function getMonthlyPriceFor(int $months): float
    {
        $total = $this->getPriceForMonths($months);
        if ($months <= 0) return $total;
        return round($total / $months, 2);
    }

    /**
     * Get the savings percentage for a cycle vs monthly.
     */
    public function getSavingsPercent(int $months): int
    {
        if ($months <= 1) return 0;
        $monthlyPrice = $this->getPriceForMonths(1);
        if ($monthlyPrice <= 0) return 0;

        $fullPrice = $monthlyPrice * $months;
        $actualPrice = $this->getPriceForMonths($months);

        if ($fullPrice <= 0) return 0;
        return (int) round((($fullPrice - $actualPrice) / $fullPrice) * 100);
    }

    /**
     * Check if this plan is free (all prices are 0).
     */
    public function isFree(): bool
    {
        if ($this->price > 0) return false;

        $prices = $this->prices ?? [];
        foreach ($prices as $p) {
            if ((float) $p > 0) return false;
        }

        return true;
    }

    /**
     * Get billing cycle label.
     */
    public static function billingCycleLabel(int $months): string
    {
        return match ($months) {
            1  => 'Monthly',
            3  => '3 Months',
            6  => '6 Months',
            12 => 'Yearly',
            default => $months . ' Months',
        };
    }

    /**
     * Get short billing label for display.
     */
    public static function billingCycleShort(int $months): string
    {
        return match ($months) {
            1  => '/mo',
            3  => '/3mo',
            6  => '/6mo',
            12 => '/yr',
            default => '/' . $months . 'mo',
        };
    }

    // ──────────────────────────────────────
    // Feature Helpers
    // ──────────────────────────────────────

    public function feature(string $key): mixed
    {
        $features = $this->features ?? [];

        if (array_key_exists($key, $features)) {
            return $features[$key];
        }

        $def = FeatureRegistry::get($key);
        return $def ? $def['default'] : null;
    }

    public function can(string $key): bool
    {
        return (bool) $this->feature($key);
    }

    public function limit(string $key): int
    {
        return (int) $this->feature($key);
    }

    public function isUnlimited(string $key): bool
    {
        return $this->limit($key) === -1;
    }

    public function allFeatures(): array
    {
        $defaults = FeatureRegistry::defaults();
        $planFeatures = $this->features ?? [];
        return array_merge($defaults, $planFeatures);
    }

    // ──────────────────────────────────────
    // Display Helpers
    // ──────────────────────────────────────

    public function getFormattedPriceAttribute(): string
    {
        if ($this->isFree()) return 'Free';

        $symbol = $this->getCurrencySymbol();
        return $symbol . number_format($this->price, 2);
    }

    public function getBillingLabelAttribute(): string
    {
        if ($this->isFree()) return '';

        return match ($this->billing_period) {
            'month'    => '/month',
            'year'     => '/year',
            'one-time' => ' one-time',
            default    => '/month',
        };
    }

    public function getCurrencySymbol(): string
    {
        return match ($this->currency) {
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'THB' => '฿',
            default => $this->currency . ' ',
        };
    }

    public function formatPrice(float $amount): string
    {
        if ($amount == 0) return 'Free';
        return $this->getCurrencySymbol() . number_format($amount, 2);
    }

    // ──────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function scopeStandard($query)
    {
        return $query->where('is_custom', false);
    }

    public function scopeCustom($query)
    {
        return $query->where('is_custom', true);
    }
}
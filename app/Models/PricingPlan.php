<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PricingPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'billing_period',
        'currency',
        'features',
        'is_popular',
        'is_active',
        'sort_order',
        'cta_text',
        'cta_url',
    ];

    protected $casts = [
        'features' => 'array',
        'price' => 'decimal:2',
        'is_popular' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Get formatted price display.
     */
    public function getFormattedPriceAttribute(): string
    {
        if ($this->price == 0) return 'Free';

        $symbol = match ($this->currency) {
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            default => $this->currency . ' ',
        };

        return $symbol . number_format($this->price, 2);
    }

    /**
     * Get billing label.
     */
    public function getBillingLabelAttribute(): string
    {
        if ($this->price == 0) return '';

        return match ($this->billing_period) {
            'month' => '/month',
            'year' => '/year',
            'one-time' => ' one-time',
            default => '',
        };
    }

    /**
     * Scope active plans.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
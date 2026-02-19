<?php

namespace Database\Seeders;

use App\Models\PricingPlan;
use Illuminate\Database\Seeder;

class PricingPlanSeeder extends Seeder
{
    public function run(): void
    {
        PricingPlan::updateOrCreate(['slug' => 'basic'], [
            'name' => 'Basic',
            'description' => 'Perfect for small teams getting started',
            'price' => 0,
            'billing_period' => 'month',
            'currency' => 'USD',
            'features' => [
                '1 Telegram Bot',
                '5 Groups',
                '10 Keywords',
                'Basic Forwarding',
                'Community Support',
            ],
            'is_popular' => false,
            'is_active' => true,
            'sort_order' => 1,
            'cta_text' => 'Get Started Free',
            'cta_url' => '/register',
        ]);

        PricingPlan::updateOrCreate(['slug' => 'pro'], [
            'name' => 'Pro',
            'description' => 'For growing teams that need more power',
            'price' => 29.00,
            'billing_period' => 'month',
            'currency' => 'USD',
            'features' => [
                '5 Telegram Bots',
                'Unlimited Groups',
                'Unlimited Keywords',
                'Topic Forwarding',
                'Scheduled Messages',
                'Media Support',
                'Audit Logs',
                'Priority Support',
            ],
            'is_popular' => true,
            'is_active' => true,
            'sort_order' => 2,
            'cta_text' => 'Start Pro Trial',
            'cta_url' => '/register',
        ]);

        PricingPlan::updateOrCreate(['slug' => 'enterprise'], [
            'name' => 'Enterprise',
            'description' => 'For large organizations with custom needs',
            'price' => 99.00,
            'billing_period' => 'month',
            'currency' => 'USD',
            'features' => [
                'Unlimited Bots',
                'Unlimited Groups',
                'Unlimited Keywords',
                'All Pro Features',
                'Multi-Company Support',
                'Custom Integrations',
                'Advanced Analytics',
                'Dedicated Support',
                'SLA Guarantee',
            ],
            'is_popular' => false,
            'is_active' => true,
            'sort_order' => 3,
            'cta_text' => 'Contact Sales',
            'cta_url' => '/register',
        ]);
    }
}
<?php

namespace Database\Seeders;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Seeder;

class SubscriptionPlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Free',
                'slug' => 'free',
                'description' => 'Get started with basic forwarding features.',
                'price' => 0,
                'billing_period' => 'month',
                'currency' => 'USD',
                'is_custom' => false,
                'is_active' => true,
                'sort_order' => 0,
                'features' => [
                    'max_bots' => 1,
                    'max_groups_per_bot' => 2,
                    'max_keywords_per_bot' => 3,
                    'can_schedule_messages' => false,
                    'max_scheduled_per_day' => 0,
                    'can_use_topic_mapping' => false,
                    'can_forward_media' => true,
                    'can_auto_detect_chats' => false,
                    'can_view_audit_logs' => true,
                    'max_log_retention_days' => 7,
                    'can_export_logs' => false,
                    'has_priority_support' => false,
                    'can_use_api' => false,
                ],
            ],
            [
                'name' => 'Pro',
                'slug' => 'pro',
                'description' => 'For teams that need more power and flexibility.',
                'price' => 19.00,
                'billing_period' => 'month',
                'currency' => 'USD',
                'is_custom' => false,
                'is_active' => true,
                'sort_order' => 1,
                'features' => [
                    'max_bots' => 5,
                    'max_groups_per_bot' => 20,
                    'max_keywords_per_bot' => 50,
                    'can_schedule_messages' => true,
                    'max_scheduled_per_day' => 50,
                    'can_use_topic_mapping' => true,
                    'can_forward_media' => true,
                    'can_auto_detect_chats' => true,
                    'can_view_audit_logs' => true,
                    'max_log_retention_days' => 90,
                    'can_export_logs' => true,
                    'has_priority_support' => false,
                    'can_use_api' => true,
                ],
            ],
            [
                'name' => 'Enterprise',
                'slug' => 'enterprise',
                'description' => 'Unlimited everything with priority support.',
                'price' => 49.00,
                'billing_period' => 'month',
                'currency' => 'USD',
                'is_custom' => false,
                'is_active' => true,
                'sort_order' => 2,
                'features' => [
                    'max_bots' => -1,             // unlimited
                    'max_groups_per_bot' => -1,
                    'max_keywords_per_bot' => -1,
                    'can_schedule_messages' => true,
                    'max_scheduled_per_day' => -1,
                    'can_use_topic_mapping' => true,
                    'can_forward_media' => true,
                    'can_auto_detect_chats' => true,
                    'can_view_audit_logs' => true,
                    'max_log_retention_days' => -1,
                    'can_export_logs' => true,
                    'has_priority_support' => true,
                    'can_use_api' => true,
                ],
            ],
        ];

        foreach ($plans as $plan) {
            SubscriptionPlan::updateOrCreate(
                ['slug' => $plan['slug']],
                $plan
            );
        }
    }
}
<?php

namespace App\Services;

/**
 * ═══════════════════════════════════════════════════════════════
 * FEATURE REGISTRY — Single Source of Truth
 * ═══════════════════════════════════════════════════════════════
 *
 * When you add a NEW feature in the future, just add ONE entry here.
 * It will automatically appear in the plan editor UI, middleware checks,
 * and everywhere else. No rewriting plan configs!
 */
class FeatureRegistry
{
    /**
     * All available features grouped by category.
     *
     * Types:
     *   'boolean' — on/off toggle (e.g., can_schedule_messages)
     *   'limit'   — numeric limit (e.g., max_bots = 5, -1 = unlimited)
     */
    public static function all(): array
    {
        return [
            'Bots & Groups' => [
                'max_bots' => [
                    'label' => 'Maximum Bots',
                    'description' => 'How many bots the user/company can create',
                    'type' => 'limit',
                    'default' => 1,
                ],
                'max_groups_per_bot' => [
                    'label' => 'Maximum Groups per Bot',
                    'description' => 'How many target groups each bot can have',
                    'type' => 'limit',
                    'default' => 2,
                ],
                'max_keywords_per_bot' => [
                    'label' => 'Maximum Keywords per Bot',
                    'description' => 'How many forward keywords each bot can have',
                    'type' => 'limit',
                    'default' => 3,
                ],
            ],

            'Forwarding' => [
                'can_schedule_messages' => [
                    'label' => 'Scheduled Messages',
                    'description' => 'Allow scheduling messages for future delivery',
                    'type' => 'boolean',
                    'default' => false,
                ],
                'max_scheduled_per_day' => [
                    'label' => 'Max Scheduled Messages per Day',
                    'description' => 'Daily limit for scheduled messages (-1 = unlimited)',
                    'type' => 'limit',
                    'default' => 0,
                ],
                'can_use_topic_mapping' => [
                    'label' => 'Topic Mapping',
                    'description' => 'Allow mapping keywords to specific forum topics',
                    'type' => 'boolean',
                    'default' => false,
                ],
                'can_forward_media' => [
                    'label' => 'Media Forwarding',
                    'description' => 'Allow forwarding photos, videos, documents, etc.',
                    'type' => 'boolean',
                    'default' => true,
                ],
            ],

            'Detection & Monitoring' => [
                'can_auto_detect_chats' => [
                    'label' => 'Auto-Detect Chats',
                    'description' => 'Automatically detect groups/channels the bot is added to',
                    'type' => 'boolean',
                    'default' => false,
                ],
                'can_view_audit_logs' => [
                    'label' => 'Audit Logs',
                    'description' => 'Access to view forward/audit logs',
                    'type' => 'boolean',
                    'default' => true,
                ],
                'max_log_retention_days' => [
                    'label' => 'Log Retention (Days)',
                    'description' => 'How many days to keep logs (-1 = unlimited)',
                    'type' => 'limit',
                    'default' => 7,
                ],
            ],

            'Support & Extras' => [
                'can_export_logs' => [
                    'label' => 'Export Logs',
                    'description' => 'Allow exporting audit logs to CSV',
                    'type' => 'boolean',
                    'default' => false,
                ],
                'has_priority_support' => [
                    'label' => 'Priority Support',
                    'description' => 'Access to priority support channels',
                    'type' => 'boolean',
                    'default' => false,
                ],
                'can_use_api' => [
                    'label' => 'API Access',
                    'description' => 'Allow using the REST API with tokens',
                    'type' => 'boolean',
                    'default' => false,
                ],
            ],
        ];
    }

    /**
     * Get flat array of all feature keys.
     */
    public static function keys(): array
    {
        $keys = [];
        foreach (static::all() as $features) {
            $keys = array_merge($keys, array_keys($features));
        }
        return $keys;
    }

    /**
     * Get a single feature definition.
     */
    public static function get(string $key): ?array
    {
        foreach (static::all() as $features) {
            if (isset($features[$key])) {
                return $features[$key];
            }
        }
        return null;
    }

    /**
     * Get the default value for a single feature.
     */
    public static function default(string $key): mixed
    {
        foreach (static::all() as $group => $features) {
            if (isset($features[$key])) {
                return $features[$key]['default'];
            }
        }
        return null;
    }

    /**
     * Get default values for all features (used for "free" fallback).
     */
    public static function defaults(): array
    {
        $defaults = [];
        foreach (static::all() as $features) {
            foreach ($features as $key => $config) {
                $defaults[$key] = $config['default'];
            }
        }
        return $defaults;
    }

    /**
     * Get only boolean feature keys.
     */
    public static function booleanKeys(): array
    {
        $keys = [];
        foreach (static::all() as $features) {
            foreach ($features as $key => $config) {
                if ($config['type'] === 'boolean') {
                    $keys[] = $key;
                }
            }
        }
        return $keys;
    }

    /**
     * Get only limit feature keys.
     */
    public static function limitKeys(): array
    {
        $keys = [];
        foreach (static::all() as $features) {
            foreach ($features as $key => $config) {
                if ($config['type'] === 'limit') {
                    $keys[] = $key;
                }
            }
        }
        return $keys;
    }
}
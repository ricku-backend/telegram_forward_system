<?php

namespace Database\Seeders;

use App\Models\LandingSection;
use Illuminate\Database\Seeder;

class LandingSectionSeeder extends Seeder
{
    public function run(): void
    {
        $features = [
            ['key' => 'feature_1', 'title' => 'Keyword Detection', 'desc' => 'Automatically detect keywords in messages and forward them to the right groups. Supports /commands and topic routing.', 'icon' => '🔗', 'color' => 'blue'],
            ['key' => 'feature_2', 'title' => 'Topic Routing', 'desc' => 'Forward messages to specific forum topics within groups. Support for /command=TopicName syntax.', 'icon' => '💬', 'color' => 'cyan'],
            ['key' => 'feature_3', 'title' => 'Scheduled Messages', 'desc' => 'Schedule text, photos, videos, and files to be sent at any time. Supports all media types.', 'icon' => '⏰', 'color' => 'purple'],
            ['key' => 'feature_4', 'title' => 'Audit Logs', 'desc' => 'Complete audit trail of all forwarded messages with media preview, user info, and export capabilities.', 'icon' => '📊', 'color' => 'green'],
            ['key' => 'feature_5', 'title' => 'Multi-Bot & Groups', 'desc' => 'Manage multiple bots and groups from a single dashboard. Auto-detect new groups and forum topics.', 'icon' => '🤖', 'color' => 'orange'],
            ['key' => 'feature_6', 'title' => 'Role-Based Access', 'desc' => 'Multi-tenant with Super Admin, Company Admin, and User roles. Granular permission control per user.', 'icon' => '🔐', 'color' => 'pink'],
        ];

        foreach ($features as $i => $f) {
            LandingSection::updateOrCreate(['section_key' => $f['key']], [
                'section_type' => 'feature',
                'title' => $f['title'],
                'description' => $f['desc'],
                'icon' => $f['icon'],
                'color' => $f['color'],
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }

        $aboutCards = [
            ['key' => 'about_1', 'title' => 'Instant Setup', 'desc' => 'Add your bot token, set up keywords, and start forwarding in under 2 minutes.', 'icon' => '⚡', 'color' => 'blue'],
            ['key' => 'about_2', 'title' => 'Reliable & Secure', 'desc' => 'Encrypted bot tokens, role-based access, and complete audit trail for compliance.', 'icon' => '🛡️', 'color' => 'green'],
            ['key' => 'about_3', 'title' => 'Always Evolving', 'desc' => 'Regular updates with new features, media support, scheduling, and more.', 'icon' => '🔄', 'color' => 'purple'],
        ];

        foreach ($aboutCards as $i => $a) {
            LandingSection::updateOrCreate(['section_key' => $a['key']], [
                'section_type' => 'about',
                'title' => $a['title'],
                'description' => $a['desc'],
                'icon' => $a['icon'],
                'color' => $a['color'],
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }

        $privacyCards = [
            ['key' => 'privacy_1', 'title' => 'End-to-End Encryption', 'desc' => 'All bot tokens and sensitive data are encrypted at rest using AES-256. Your credentials never leave the server unprotected.', 'icon' => '🔒', 'color' => 'green'],
            ['key' => 'privacy_2', 'title' => 'No Message Storage', 'desc' => 'We forward your messages in real-time without storing content on our servers. Only metadata is logged for your audit trail.', 'icon' => '🗑️', 'color' => 'blue'],
            ['key' => 'privacy_3', 'title' => 'GDPR Compliant', 'desc' => 'Full data ownership. Export or delete your data at any time. Auto-delete logs with configurable retention policies.', 'icon' => '📋', 'color' => 'purple'],
            ['key' => 'privacy_4', 'title' => 'Role-Based Isolation', 'desc' => 'Multi-tenant architecture ensures complete data isolation between companies. Users only see what they are permitted to.', 'icon' => '👥', 'color' => 'cyan'],
        ];

        foreach ($privacyCards as $i => $p) {
            LandingSection::updateOrCreate(['section_key' => $p['key']], [
                'section_type' => 'privacy',
                'title' => $p['title'],
                'description' => $p['desc'],
                'icon' => $p['icon'],
                'color' => $p['color'],
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }
    }
}
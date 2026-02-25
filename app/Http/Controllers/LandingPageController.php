<?php

namespace App\Http\Controllers;

use App\Models\LandingSection;
use App\Models\SiteSetting;
use App\Models\SubscriptionPlan;

class LandingPageController extends Controller
{
    public function index()
    {
        $landingEnabled = SiteSetting::get('landing_page_enabled', '1');

        if ($landingEnabled !== '1') {
            return redirect()->route('login');
        }

        // ★ NOW uses SubscriptionPlan instead of PricingPlan
        $plans = SubscriptionPlan::where('is_active', true)
            ->orderBy('price')
            ->get();

        $features = LandingSection::active()->ofType('feature')->get();
        $aboutCards = LandingSection::active()->ofType('about')->get();
        $privacyCards = LandingSection::active()->ofType('privacy')->get();
        $customSections = LandingSection::active()->ofType('custom')->get();

        $s = fn($key, $default = '') => SiteSetting::get($key, $default);

        // Get global font for landing page (no user logged in)
        $fontConfig = SiteSetting::effectiveFont(null);

        // ★ Trial popup setting — admin can turn on/off
        $trialPopupEnabled = SiteSetting::get('landing_trial_popup_enabled', '1') === '1';

        $settings = [
            'site_name'            => SiteSetting::siteName(),
            'logo_url'             => SiteSetting::logoUrl(),
            'default_theme'        => $s('landing_default_theme', 'dark'),
            // Font
            'font_name'            => $fontConfig['name'],
            'font_family'          => $fontConfig['family'],
            'font_url'             => $fontConfig['url'],
            // Hero
            'hero_badge'           => $s('landing_hero_badge', 'Powering Telegram Automation'),
            'hero_title'           => $s('landing_hero_title', 'Smart Telegram Forwarding'),
            'hero_subtitle'        => $s('landing_hero_subtitle', 'Automate your Telegram message forwarding with powerful keyword detection, topic routing, and scheduled messages.'),
            'hero_cta_primary'     => $s('landing_hero_cta_primary', 'Get Started'),
            'hero_cta_secondary'   => $s('landing_hero_cta_secondary', 'Learn More'),
            'hero_stat_1_value'    => $s('landing_hero_stat_1_value', '∞'),
            'hero_stat_1_label'    => $s('landing_hero_stat_1_label', 'Messages'),
            'hero_stat_2_value'    => $s('landing_hero_stat_2_value', '24/7'),
            'hero_stat_2_label'    => $s('landing_hero_stat_2_label', 'Automation'),
            'hero_stat_3_value'    => $s('landing_hero_stat_3_value', '0ms'),
            'hero_stat_3_label'    => $s('landing_hero_stat_3_label', 'Delay'),
            // Section titles
            'features_title'       => $s('landing_features_title', 'Powerful Features'),
            'features_subtitle'    => $s('landing_features_subtitle', 'Everything you need to automate and manage your Telegram forwarding'),
            'pricing_title'        => $s('landing_pricing_title', 'Simple, Transparent Pricing'),
            'pricing_subtitle'     => $s('landing_pricing_subtitle', 'Choose the plan that fits your needs. Upgrade or downgrade anytime.'),
            'about_title'          => $s('landing_about_title', 'Why Choose Us?'),
            'about_description'    => $s('landing_about_description', 'We built the most powerful Telegram forwarding platform so you can focus on what matters — your community.'),
            'privacy_title'        => $s('landing_privacy_title', 'Your Data is Safe With Us'),
            'privacy_subtitle'     => $s('landing_privacy_subtitle', 'Security and privacy are at the core of everything we build. Your chats and data are encrypted and protected.'),
            'cta_title'            => $s('landing_cta_title', 'Ready to Supercharge Your Telegram?'),
            'cta_description'      => $s('landing_cta_description', 'Join thousands of teams who trust our platform for their Telegram automation needs.'),
            'cta_btn_primary'      => $s('landing_cta_btn_primary', 'Start Free Today'),
            'cta_btn_secondary'    => $s('landing_cta_btn_secondary', 'Login'),
            'footer_text'          => $s('landing_footer_text', ''),
            // Animation speeds
            'anim_hero'            => $s('landing_anim_hero', '0.8'),
            'anim_features'        => $s('landing_anim_features', '0.8'),
            'anim_pricing'         => $s('landing_anim_pricing', '0.8'),
            'anim_about'           => $s('landing_anim_about', '0.8'),
            'anim_privacy'         => $s('landing_anim_privacy', '0.8'),
            'anim_cta'             => $s('landing_anim_cta', '0.8'),
            // Trial popup
            'trial_popup_enabled'  => $trialPopupEnabled,
        ];

        return view('landing', compact('plans', 'features', 'aboutCards', 'privacyCards', 'customSections', 'settings'));
    }
}
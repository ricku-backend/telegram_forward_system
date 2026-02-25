<?php

namespace App\Http\Controllers;

use App\Models\LandingSection;
use App\Models\PricingPlan;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class LandingSettingsController extends Controller
{
    /**
     * Landing settings index — shows all settings, sections, and plans.
     */
    public function index()
    {
        $s = fn($key, $default = '') => SiteSetting::get($key, $default);

        $settings = [
            'landing_page_enabled'     => $s('landing_page_enabled', '1'),
            'landing_default_theme'    => $s('landing_default_theme', 'dark'),
            // ★ Trial Popup toggle
            'landing_trial_popup_enabled' => $s('landing_trial_popup_enabled', '1'),
            // Hero
            'landing_hero_badge'       => $s('landing_hero_badge', 'Powering Telegram Automation'),
            'landing_hero_title'       => $s('landing_hero_title', 'Smart Telegram Forwarding'),
            'landing_hero_subtitle'    => $s('landing_hero_subtitle', 'Automate your Telegram message forwarding with powerful keyword detection, topic routing, and scheduled messages.'),
            'landing_hero_cta_primary' => $s('landing_hero_cta_primary', 'Get Started'),
            'landing_hero_cta_secondary' => $s('landing_hero_cta_secondary', 'Learn More'),
            'hero_stat_1_value'        => $s('landing_hero_stat_1_value', '∞'),
            'hero_stat_1_label'        => $s('landing_hero_stat_1_label', 'Messages'),
            'hero_stat_2_value'        => $s('landing_hero_stat_2_value', '24/7'),
            'hero_stat_2_label'        => $s('landing_hero_stat_2_label', 'Automation'),
            'hero_stat_3_value'        => $s('landing_hero_stat_3_value', '0ms'),
            'hero_stat_3_label'        => $s('landing_hero_stat_3_label', 'Delay'),
            // Section titles
            'landing_features_title'   => $s('landing_features_title', 'Powerful Features'),
            'landing_features_subtitle' => $s('landing_features_subtitle', 'Everything you need to automate and manage your Telegram forwarding'),
            'landing_pricing_title'    => $s('landing_pricing_title', 'Simple, Transparent Pricing'),
            'landing_pricing_subtitle' => $s('landing_pricing_subtitle', 'Choose the plan that fits your needs. Upgrade or downgrade anytime.'),
            'landing_about_title'      => $s('landing_about_title', 'Why Choose Us?'),
            'landing_about_description' => $s('landing_about_description', 'We built the most powerful Telegram forwarding platform so you can focus on what matters — your community.'),
            'landing_privacy_title'    => $s('landing_privacy_title', 'Your Data is Safe With Us'),
            'landing_privacy_subtitle' => $s('landing_privacy_subtitle', 'Security and privacy are at the core of everything we build. Your chats and data are encrypted and protected.'),
            'landing_cta_title'        => $s('landing_cta_title', 'Ready to Supercharge Your Telegram?'),
            'landing_cta_description'  => $s('landing_cta_description', 'Join thousands of teams who trust our platform for their Telegram automation needs.'),
            'landing_cta_btn_primary'  => $s('landing_cta_btn_primary', 'Start Free Today'),
            'landing_cta_btn_secondary' => $s('landing_cta_btn_secondary', 'Login'),
            'landing_footer_text'      => $s('landing_footer_text', ''),
            // Animation speeds
            'anim_hero'                => $s('landing_anim_hero', '0.8'),
            'anim_features'            => $s('landing_anim_features', '0.8'),
            'anim_pricing'             => $s('landing_anim_pricing', '0.8'),
            'anim_about'               => $s('landing_anim_about', '0.8'),
            'anim_privacy'             => $s('landing_anim_privacy', '0.8'),
            'anim_cta'                 => $s('landing_anim_cta', '0.8'),
        ];

        $plans = PricingPlan::orderBy('sort_order')->get();
        $sections = LandingSection::orderBy('section_type')->orderBy('sort_order')->get();

        return view('settings.landing', compact('settings', 'plans', 'sections'));
    }

    /**
     * Update all landing page text settings (from the big form).
     */
    public function updateSettings(Request $request)
    {
        $rules = [];
        foreach ($request->all() as $key => $value) {
            if (str_starts_with($key, 'landing_')) {
                $rules[$key] = 'nullable|string|max:500';
            }
        }
        $validated = $request->validate($rules);

        foreach ($validated as $key => $value) {
            if (str_starts_with($key, 'landing_')) {
                SiteSetting::set($key, $value ?? '');
            }
        }

        return back()->with('success', 'Landing page settings updated successfully.');
    }

    // ──────────────────────────────────────
    // Pricing Plans
    // ─────��────────────────────────────────

    public function createPlan()
    {
        return view('settings.landing-plan-form', ['plan' => null]);
    }

    public function storePlan(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:50',
            'description'   => 'nullable|string|max:200',
            'price'         => 'required|numeric|min:0',
            'billing_label' => 'nullable|string|max:30',
            'currency'      => 'nullable|string|max:5',
            'features'      => 'nullable|string',
            'cta_text'      => 'required|string|max:50',
            'cta_url'       => 'nullable|url|max:255',
            'is_popular'    => 'boolean',
            'is_active'     => 'boolean',
            'sort_order'    => 'required|integer|min:0',
        ]);

        $validated['is_popular'] = $request->boolean('is_popular');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['features'] = array_filter(array_map('trim', explode("\n", $validated['features'] ?? '')));

        PricingPlan::create($validated);

        return redirect()->route('settings.landing')->with('success', 'Pricing plan created.');
    }

    public function editPlan(PricingPlan $plan)
    {
        return view('settings.landing-plan-form', compact('plan'));
    }

    public function updatePlan(Request $request, PricingPlan $plan)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:50',
            'description'   => 'nullable|string|max:200',
            'price'         => 'required|numeric|min:0',
            'billing_label' => 'nullable|string|max:30',
            'currency'      => 'nullable|string|max:5',
            'features'      => 'nullable|string',
            'cta_text'      => 'required|string|max:50',
            'cta_url'       => 'nullable|url|max:255',
            'is_popular'    => 'boolean',
            'is_active'     => 'boolean',
            'sort_order'    => 'required|integer|min:0',
        ]);

        $validated['is_popular'] = $request->boolean('is_popular');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['features'] = array_filter(array_map('trim', explode("\n", $validated['features'] ?? '')));

        $plan->update($validated);

        return redirect()->route('settings.landing')->with('success', 'Pricing plan updated.');
    }

    public function destroyPlan(PricingPlan $plan)
    {
        $plan->delete();
        return redirect()->route('settings.landing')->with('success', 'Pricing plan deleted.');
    }

    // ──────────────────────────────────────
    // Landing Sections (Features, About, Privacy, Custom)
    // ──────────────────────────────────────

    public function createSection()
    {
        return view('settings.landing-section-form', ['section' => null]);
    }

    public function storeSection(Request $request)
    {
        $validated = $request->validate([
            'section_type' => 'required|in:feature,about,privacy,custom',
            'title'        => 'required|string|max:100',
            'description'  => 'nullable|string|max:500',
            'icon'         => 'required|string|max:10',
            'color'        => 'required|string|max:20',
            'sort_order'   => 'required|integer|min:0',
            'is_active'    => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['section_key'] = $validated['section_type'] . '_' . time();

        LandingSection::create($validated);

        return redirect()->route('settings.landing')->with('success', 'Section card created.');
    }

    public function editSection(LandingSection $section)
    {
        return view('settings.landing-section-form', compact('section'));
    }

    public function updateSection(Request $request, LandingSection $section)
    {
        $validated = $request->validate([
            'section_type' => 'required|in:feature,about,privacy,custom',
            'title'        => 'required|string|max:100',
            'description'  => 'nullable|string|max:500',
            'icon'         => 'required|string|max:10',
            'color'        => 'required|string|max:20',
            'sort_order'   => 'required|integer|min:0',
            'is_active'    => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $section->update($validated);

        return redirect()->route('settings.landing')->with('success', 'Section card updated.');
    }

    public function destroySection(LandingSection $section)
    {
        $section->delete();
        return redirect()->route('settings.landing')->with('success', 'Section card deleted.');
    }
}
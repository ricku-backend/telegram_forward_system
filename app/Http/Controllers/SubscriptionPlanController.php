<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPlan;
use App\Models\Subscription;
use App\Models\Subscriber;
use App\Models\Company;
use App\Models\SiteSetting;
use App\Services\FeatureRegistry;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SubscriptionPlanController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isSuperAdmin()) {
            $plans = SubscriptionPlan::orderBy('sort_order')->orderBy('price')->get();

            $subscriptionCounts = Subscription::where('status', 'active')
                ->selectRaw('plan_id, count(*) as count')
                ->groupBy('plan_id')
                ->pluck('count', 'plan_id')
                ->toArray();

            return view('plans.index', compact('plans', 'subscriptionCounts'));
        }

        $plans = SubscriptionPlan::where('is_active', true)->orderBy('sort_order')->orderBy('price')->get();
        $currentSub = null;
        $currentPlan = null;

        if ($user->company_id) {
            $currentSub = $user->company->subscriptions()
                ->whereIn('status', ['active', 'cancelled'])
                ->latest()
                ->first();

            // Only show as current if active OR cancelled but not yet expired
            if ($currentSub && ($currentSub->isActive() || ($currentSub->isCancelled() && $currentSub->ends_at && $currentSub->ends_at->isFuture()))) {
                $currentPlan = $currentSub->plan;
            } else {
                $currentSub = null;
                $currentPlan = null;
            }
        }

        $registry = FeatureRegistry::all();

        // ★ NEW: Trial settings for plans page popup
        $trialSettings = [
            'enabled'       => SiteSetting::get('trial_enabled', '1') === '1',
            'plans_enabled' => SiteSetting::get('trial_plans_enabled', '1') === '1',
            'days'          => (int) SiteSetting::get('trial_days', 7),
            'plan_id'       => SiteSetting::get('trial_plan_id', ''),
            'headline'      => SiteSetting::get('trial_headline', 'Try It Free for 7 Days!'),
            'description'   => SiteSetting::get('trial_description', 'Get full access to all forwarding bot features. No credit card required.'),
        ];

        // Check if user's company already had a trial
        $hadTrial = false;
        if ($user->company_id) {
            $hadTrial = $user->company->subscriptions()
                ->where('is_trial', true)
                ->exists();
        }

        // Determine if we should show the trial popup
        $showTrialPopup = $trialSettings['enabled']
            && $trialSettings['plans_enabled']
            && !$hadTrial
            && $currentPlan
            && $currentPlan->isFree()
            && !session('trial_offer_dismissed');

        // Determine which plan the trial upgrades to
        $trialPlan = null;
        if ($showTrialPopup && $trialSettings['plan_id']) {
            $trialPlan = SubscriptionPlan::where('id', $trialSettings['plan_id'])->where('is_active', true)->first();
        }
        if ($showTrialPopup && !$trialPlan) {
            // Default: pick the first paid plan
            $trialPlan = $plans->first(fn($p) => $p->price > 0);
        }

        return view('plans.user-plans', compact(
            'plans', 'currentPlan', 'currentSub', 'registry',
            'trialSettings', 'showTrialPopup', 'trialPlan', 'hadTrial'
        ));
    }

    public function subscribe(Request $request)
    {
        $request->validate([
            'plan_id'        => 'required|exists:subscription_plans,id',
            'billing_months' => 'required|integer|in:1,3,6,12',
        ]);

        $user = $request->user();
        $plan = SubscriptionPlan::findOrFail($request->plan_id);
        $billingMonths = (int) $request->billing_months;

        if (!$user->company_id) {
            return redirect()->back()->with('error', 'You must belong to a company to subscribe to a plan.');
        }

        // Verify the billing cycle is available for this plan
        $availablePrices = $plan->getAvailablePrices();
        if (!isset($availablePrices[(string) $billingMonths])) {
            return redirect()->back()->with('error', 'This billing cycle is not available for this plan.');
        }

        $company = $user->company;

        // Cancel current active subscription
        $company->subscriptions()->where('status', 'active')->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        // Calculate ends_at — free plans never expire
        $endsAt = $plan->isFree() ? null : Subscription::calculateEndsAt($billingMonths);

        $subscription = Subscription::create([
            'company_id'     => $company->id,
            'plan_id'        => $plan->id,
            'billing_months' => $billingMonths,
            'status'         => 'active',
            'starts_at'      => now(),
            'ends_at'        => $endsAt,
        ]);

        // ★ Auto-create subscriber record
        $this->autoCreateSubscriber($company, $subscription, $plan, $endsAt);

        // Send notification
        NotificationService::notifyCompany(
            $company->id,
            'system',
            'Plan Changed',
            "You've switched to the {$plan->name} plan ({$plan->billingCycleLabel($billingMonths)}).",
            route('plans.index'),
            ['plan_id' => $plan->id, 'subscription_id' => $subscription->id],
        );

        return redirect()->route('plans.index')
            ->with('success', "You've switched to the {$plan->name} plan ({$plan->billingCycleLabel($billingMonths)})!");
    }

    /**
     * Start a 7-day free trial for the user's company.
     * Called from the free trial popup on the dashboard or plans page.
     */
    public function startFreeTrial(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:subscription_plans,id',
        ]);

        $user = $request->user();
        $plan = SubscriptionPlan::findOrFail($request->plan_id);

        if (!$user->company_id) {
            return redirect()->back()->with('error', 'You must belong to a company to start a trial.');
        }

        $company = $user->company;

        // Check if company already had a trial before
        $hadTrial = $company->subscriptions()
            ->where('is_trial', true)
            ->exists();

        if ($hadTrial) {
            return redirect()->back()->with('error', 'Your company has already used a free trial.');
        }

        // Cancel current active subscription
        $company->subscriptions()->where('status', 'active')->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        // ★ Use configurable trial days
        $trialDays = (int) SiteSetting::get('trial_days', 7);
        $trialEndsAt = now()->addDays($trialDays);

        $subscription = Subscription::create([
            'company_id'     => $company->id,
            'plan_id'        => $plan->id,
            'billing_months' => 1,
            'status'         => 'active',
            'starts_at'      => now(),
            'ends_at'        => $trialEndsAt,
            'is_trial'       => true,
            'trial_ends_at'  => $trialEndsAt,
        ]);

        // ★ Auto-create subscriber record for trial
        $this->autoCreateSubscriber($company, $subscription, $plan, $trialEndsAt, true, $trialEndsAt);

        // Dismiss the popup so it doesn't show again
        session(['trial_offer_dismissed' => true, 'trial_offer_dismissed_at' => now()->toIsoString()]);

        NotificationService::notifyCompany(
            $company->id,
            'system',
            '🎉 Free Trial Started!',
            "You're now on a {$trialDays}-day free trial of the {$plan->name} plan! Trial ends on {$trialEndsAt->format('M d, Y')}.",
            route('plans.index'),
            ['plan_id' => $plan->id, 'subscription_id' => $subscription->id, 'is_trial' => true],
        );

        return redirect()->route('plans.index')
            ->with('success', "🎉 Your {$trialDays}-day free trial of {$plan->name} has started! Enjoy premium features until {$trialEndsAt->format('M d, Y')}.");
    }

    /**
     * User/company cancels their own subscription.
     */
    public function cancelMySubscription(Request $request)
    {
        $user = $request->user();

        if (!$user->company_id) {
            return redirect()->back()->with('error', 'No active subscription found.');
        }

        $company = $user->company;
        $activeSub = $company->subscriptions()->where('status', 'active')->latest()->first();

        if (!$activeSub) {
            return redirect()->back()->with('error', 'No active subscription to cancel.');
        }

        // If it's a free plan, just cancel immediately
        if (!$activeSub->ends_at) {
            $activeSub->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
            ]);

            // ★ Update linked subscriber
            Subscriber::where('subscription_id', $activeSub->id)->update(['status' => 'cancelled']);

            NotificationService::notifyCompany(
                $company->id,
                'system',
                'Subscription Cancelled',
                'Your free plan subscription has been cancelled.',
                route('plans.index'),
            );

            return redirect()->route('plans.index')
                ->with('success', 'Your subscription has been cancelled.');
        }

        // For paid plans: mark as cancelled but keep active until ends_at
        $activeSub->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        // ★ Update linked subscriber
        Subscriber::where('subscription_id', $activeSub->id)->update(['status' => 'cancelled']);

        NotificationService::notifyCompany(
            $company->id,
            'system',
            'Subscription Cancelled',
            "Your {$activeSub->plan->name} plan has been cancelled. You'll continue to have access until {$activeSub->ends_at->format('M d, Y')}.",
            route('plans.index'),
            ['subscription_id' => $activeSub->id],
        );

        return redirect()->route('plans.index')
            ->with('success', "Your subscription has been cancelled. You'll continue to have access until {$activeSub->ends_at->format('M d, Y')}.");
    }

    public function create()
    {
        $featureGroups = FeatureRegistry::all();
        $defaults = FeatureRegistry::defaults();
        return view('plans.create', compact('featureGroups', 'defaults'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'price'          => 'required|numeric|min:0',
            'currency'       => 'nullable|string|max:10',
            'description'    => 'nullable|string|max:500',
            'sort_order'     => 'nullable|integer|min:0',
            'prices.1'       => 'nullable|numeric|min:0',
            'prices.3'       => 'nullable|numeric|min:0',
            'prices.6'       => 'nullable|numeric|min:0',
            'prices.12'      => 'nullable|numeric|min:0',
        ]);

        $features = $this->extractFeatures($request);
        $prices = $this->extractPrices($request);

        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $counter = 1;
        while (SubscriptionPlan::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        SubscriptionPlan::create([
            'name'           => $request->name,
            'slug'           => $slug,
            'price'          => $request->price,
            'prices'         => $prices,
            'billing_period' => 'month',
            'currency'       => $request->currency ?? 'USD',
            'description'    => $request->description,
            'features'       => $features,
            'is_active'      => $request->boolean('is_active', true),
            'is_custom'      => $request->boolean('is_custom', false),
            'sort_order'     => $request->sort_order ?? 0,
        ]);

        return redirect()->route('plans.index')->with('success', 'Plan created successfully.');
    }

    public function edit(SubscriptionPlan $plan)
    {
        $featureGroups = FeatureRegistry::all();
        return view('plans.edit', compact('plan', 'featureGroups'));
    }

    public function update(Request $request, SubscriptionPlan $plan)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'price'          => 'required|numeric|min:0',
            'currency'       => 'nullable|string|max:10',
            'description'    => 'nullable|string|max:500',
            'sort_order'     => 'nullable|integer|min:0',
            'prices.1'       => 'nullable|numeric|min:0',
            'prices.3'       => 'nullable|numeric|min:0',
            'prices.6'       => 'nullable|numeric|min:0',
            'prices.12'      => 'nullable|numeric|min:0',
        ]);

        $features = $this->extractFeatures($request);
        $prices = $this->extractPrices($request);

        $plan->update([
            'name'           => $request->name,
            'price'          => $request->price,
            'prices'         => $prices,
            'currency'       => $request->currency ?? 'USD',
            'description'    => $request->description,
            'features'       => $features,
            'is_active'      => $request->boolean('is_active', true),
            'is_custom'      => $request->boolean('is_custom', false),
            'sort_order'     => $request->sort_order ?? 0,
        ]);

        return redirect()->route('plans.index')->with('success', 'Plan updated successfully.');
    }

    public function destroy(SubscriptionPlan $plan)
    {
        $activeCount = $plan->subscriptions()->where('status', 'active')->count();

        if ($activeCount > 0) {
            return redirect()->route('plans.index')
                ->with('error', "Cannot delete '{$plan->name}' — it has {$activeCount} active subscription(s). Cancel them first.");
        }

        $plan->delete();
        return redirect()->route('plans.index')->with('success', 'Plan deleted.');
    }

    public function subscriptions()
    {
        $subscriptions = Subscription::with(['company', 'plan'])->latest()->paginate(20);
        $plans = SubscriptionPlan::where('is_active', true)->orderBy('sort_order')->orderBy('price')->get();
        $companies = Company::where('is_active', true)->orderBy('name')->get();
        return view('plans.subscriptions', compact('subscriptions', 'plans', 'companies'));
    }

    public function assignPlan(Request $request)
    {
        $request->validate([
            'company_id'     => 'required|exists:companies,id',
            'plan_id'        => 'required|exists:subscription_plans,id',
            'billing_months' => 'nullable|integer|in:1,3,6,12',
            'ends_at'        => 'nullable|date|after:today',
        ]);

        $company = Company::findOrFail($request->company_id);
        $plan = SubscriptionPlan::findOrFail($request->plan_id);
        $billingMonths = (int) ($request->billing_months ?? 1);

        $company->subscriptions()->where('status', 'active')->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        $endsAt = $request->ends_at
            ? \Carbon\Carbon::parse($request->ends_at)
            : ($plan->isFree() ? null : Subscription::calculateEndsAt($billingMonths));

        $subscription = Subscription::create([
            'company_id'     => $company->id,
            'plan_id'        => $plan->id,
            'billing_months' => $billingMonths,
            'status'         => 'active',
            'starts_at'      => now(),
            'ends_at'        => $endsAt,
        ]);

        // ★ Auto-create subscriber record
        $this->autoCreateSubscriber($company, $subscription, $plan, $endsAt);

           // ★ This is the continuation of assignPlan() — paste into the full file from Batch 1
    // The assignPlan method ends with:

        // Notify the company
        NotificationService::notifyCompany(
            $company->id,
            'system',
            'Plan Assigned by Admin',
            "Your company has been assigned the {$plan->name} plan by an administrator.",
            route('plans.index'),
        );

        return redirect()->route('plans.subscriptions')
            ->with('success', "Assigned {$plan->name} plan to {$company->name}.");
    }

    public function cancelSubscription(Subscription $subscription)
    {
        $subscription->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        // ★ Update linked subscriber
        Subscriber::where('subscription_id', $subscription->id)->update(['status' => 'cancelled']);

        if ($subscription->company_id) {
            NotificationService::notifyCompany(
                $subscription->company_id,
                'system',
                'Subscription Cancelled by Admin',
                'Your subscription has been cancelled by an administrator.' .
                ($subscription->ends_at ? " Access continues until {$subscription->ends_at->format('M d, Y')}." : ''),
                route('plans.index'),
            );
        }

        return redirect()->route('plans.subscriptions')
            ->with('success', 'Subscription cancelled.');
    }

    // ──────────────────────────────────────
    // Private Helpers
    // ─────────────���────────────────────────

    /**
     * ★ NEW: Auto-create a Subscriber record when a plan is assigned/subscribed.
     */
    private function autoCreateSubscriber(
        Company $company,
        Subscription $subscription,
        SubscriptionPlan $plan,
        $endsAt,
        bool $isTrial = false,
        $trialEndsAt = null
    ): Subscriber {
        // Check if subscriber already exists for this company
        $existing = Subscriber::where('company_id', $company->id)
            ->where('subscription_id', $subscription->id)
            ->first();

        if ($existing) {
            $existing->update([
                'plan_id'       => $plan->id,
                'status'        => $isTrial ? 'trial' : 'active',
                'expires_at'    => $endsAt,
                'is_trial'      => $isTrial,
                'trial_ends_at' => $trialEndsAt,
            ]);
            return $existing;
        }

        // Get company admin email
        $admin = $company->users()->whereIn('role', ['company_admin', 'super_admin'])->first();

        return Subscriber::create([
            'company_id'           => $company->id,
            'subscription_id'      => $subscription->id,
            'plan_id'              => $plan->id,
            'customer_name'        => $company->name,
            'email'                => $admin?->email,
            'status'               => $isTrial ? 'trial' : 'active',
            'subscribed_at'        => now(),
            'expires_at'           => $endsAt,
            'is_trial'             => $isTrial,
            'trial_ends_at'        => $trialEndsAt,
            'notify_via_email'     => true,
            'notify_via_notification' => true,
            'notify_via_telegram'  => false,
            'reminder_days_before' => '30,14,7,3,1',
        ]);
    }

    private function extractFeatures(Request $request): array
    {
        $features = [];
        foreach (FeatureRegistry::keys() as $key) {
            $meta = FeatureRegistry::get($key);
            if ($meta['type'] === 'boolean') {
                $features[$key] = $request->boolean("features.{$key}");
            } else {
                $features[$key] = (int) $request->input("features.{$key}", $meta['default']);
            }
        }
        return $features;
    }

    private function extractPrices(Request $request): array
    {
        $prices = [];
        foreach ([1, 3, 6, 12] as $months) {
            $val = $request->input("prices.{$months}");
            if ($val !== null && $val !== '') {
                $prices[(string) $months] = round((float) $val, 2);
            }
        }
        return $prices;
    }
}
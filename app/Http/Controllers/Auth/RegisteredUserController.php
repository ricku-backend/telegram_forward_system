<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\SiteSetting;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Services\TurnstileService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(Request $request): View
    {
        $plans = SubscriptionPlan::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('price')
            ->get();

        $selectedPlanId = $request->query('plan');

        return view('auth.register', compact('plans', 'selectedPlanId'));
    }

    public function store(Request $request): RedirectResponse
    {
        if (settings('turnstile_enabled', false)) {
            $token = (string) $request->input('cf-turnstile-response', '');
            $turnstile = app(TurnstileService::class);

            if (!$turnstile->verify($token)) {
                return back()
                    ->withErrors(['captcha' => 'CAPTCHA verification failed. Please try again.'])
                    ->withInput();
            }
        }

        $rules = [
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password'      => ['required', 'confirmed', Rules\Password::defaults()],
            'account_type'  => ['required', 'in:user,company_admin'],
            'plan_id'       => ['nullable', 'exists:subscription_plans,id'],
            'billing_months' => ['nullable', 'integer', 'in:1,3,6,12'],
        ];

        $messages = [];

        if ($request->input('account_type') === 'company_admin') {
            $rules['company_name'] = ['required', 'string', 'max:255'];
        }

        if (SiteSetting::get('legal_require_agreement', '1') === '1') {
            $rules['agree_terms'] = ['required', 'accepted'];
            $messages['agree_terms.required'] = 'You must agree to the Terms & Conditions and Privacy Policy.';
            $messages['agree_terms.accepted'] = 'You must agree to the Terms & Conditions and Privacy Policy.';
        }

        $request->validate($rules, $messages);

        $companyId = null;
        $role = $request->input('account_type', 'user');

        // If registering as company_admin, create the company
        if ($role === 'company_admin') {
            // Generate unique slug
            $baseSlug = Str::slug($request->input('company_name'));
            $slug = $baseSlug;
            $counter = 1;
            while (Company::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }

            $company = Company::create([
                'name' => $request->input('company_name'),
                'slug' => $slug,
                'is_active' => true,
            ]);
            $companyId = $company->id;

            // Determine which plan to assign
            $planId = $request->input('plan_id');
            $billingMonths = (int) ($request->input('billing_months', 1));
            $plan = null;

            if ($planId) {
                $plan = SubscriptionPlan::find($planId);
            }

            // If no plan was chosen, use the free plan
            if (!$plan) {
                $plan = SubscriptionPlan::where('price', 0)
                    ->where('is_active', true)
                    ->first();
                $billingMonths = 1;
            }

            // Create subscription if we found a plan
            if ($plan) {
                $endsAt = $plan->isFree() ? null : Subscription::calculateEndsAt($billingMonths);

                Subscription::create([
                    'company_id'     => $company->id,
                    'plan_id'        => $plan->id,
                    'billing_months' => $billingMonths,
                    'status'         => 'active',
                    'starts_at'      => now(),
                    'ends_at'        => $endsAt,
                ]);
            }
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'company_id' => $companyId,
            'role' => $role,
            'agreed_to_terms_at' => $request->has('agree_terms') ? now() : null,
            'registered_via' => 'email',
            'last_login_via' => 'email',
            'profile_completed_at' => now(),
        ]);

        // Assign Spatie role
        $spatieRole = $role === 'company_admin' ? 'company_admin' : 'user';
        if (\Spatie\Permission\Models\Role::where('name', $spatieRole)->exists()) {
            $user->assignRole($spatieRole);
        }

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
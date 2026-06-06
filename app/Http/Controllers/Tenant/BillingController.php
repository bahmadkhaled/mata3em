<?php

namespace App\Http\Controllers\Tenant;

use App\Events\TenantPlanUpdated;
use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Services\TenantPlanSync;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BillingController extends Controller
{
    public function index(): View
    {
        $tenant = tenant();
        $tenant->load('plan');
        $subscription = $tenant->subscription('default');
        $plans = Plan::query()->where('is_active', true)->orderBy('price_monthly')->get();

        $status = 'Active';
        if ($subscription) {
            $status = match (true) {
                $subscription->onTrial() => 'Trialing',
                $subscription->pastDue() => 'Past Due',
                $subscription->canceled() => 'Canceled',
                default => 'Active',
            };
        } elseif ($tenant->onTrial()) {
            $status = 'Trialing';
        } elseif (! $tenant->is_active) {
            $status = 'Canceled';
        }

        return view('tenant.billing.index', [
            'title' => 'Billing',
            'plans' => $plans,
            'currentPlan' => $tenant->plan,
            'subscription' => $subscription,
            'status' => $status,
            'nextPaymentDate' => $subscription?->asStripeSubscription()?->current_period_end
                ? \Illuminate\Support\Carbon::createFromTimestamp($subscription->asStripeSubscription()->current_period_end)
                : null,
            'nextPaymentAmount' => $tenant->plan
                ? ($subscription && str_contains($subscription->stripe_price ?? '', 'year')
                    ? $tenant->plan->price_yearly
                    : $tenant->plan->price_monthly)
                : null,
        ]);
    }

    public function checkout(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'plan_id' => ['required', Rule::exists(Plan::class, 'id')],
            'billing_cycle' => ['required', 'in:monthly,yearly'],
        ]);

        $plan = Plan::query()->findOrFail($validated['plan_id']);
        $stripePriceId = $validated['billing_cycle'] === 'yearly'
            ? $plan->stripe_yearly_price_id
            : $plan->stripe_monthly_price_id;

        if (! $stripePriceId) {
            return back()->with('error', 'This plan is not configured for billing yet. Run StripePlanSeeder.');
        }

        $tenant = tenant();

        if ($tenant->subscribed('default')) {
            $tenant->subscription('default')->swap($stripePriceId);

            app(TenantPlanSync::class)->syncFromStripePrice($tenant, $stripePriceId);

            return redirect()
                ->to(tenant_route('tenant.billing.index'))
                ->with('success', "You're now on the {$plan->name} plan!");
        }

        return $tenant->newSubscription('default', $stripePriceId)
            ->checkout([
                'success_url' => tenant_route('tenant.billing.success').'?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => tenant_route('tenant.billing.index'),
            ]);
    }

    public function success(): View
    {
        $tenant = tenant();

        event(new TenantPlanUpdated($tenant));

        $tenant->refresh();

        return view('tenant.billing.success', [
            'title' => 'Subscription active',
            'plan' => $tenant->plan,
        ]);
    }

    public function portal(): RedirectResponse
    {
        return tenant()->redirectToBillingPortal(tenant_route('tenant.billing.index'));
    }
}

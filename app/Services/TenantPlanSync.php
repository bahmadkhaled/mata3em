<?php

namespace App\Services;

use App\Models\Plan;
use App\Models\Tenant;

class TenantPlanSync
{
    public function syncFromStripePrice(Tenant $tenant, ?string $stripePriceId): void
    {
        if (! $stripePriceId) {
            return;
        }

        $plan = Plan::query()
            ->where('stripe_monthly_price_id', $stripePriceId)
            ->orWhere('stripe_yearly_price_id', $stripePriceId)
            ->first();

        if ($plan) {
            $tenant->update([
                'plan_id' => $plan->id,
                'is_active' => true,
            ]);
        }
    }

    public function syncFromSubscription(Tenant $tenant): void
    {
        $subscription = $tenant->subscription('default');

        if (! $subscription || ! $subscription->valid()) {
            return;
        }

        $this->syncFromStripePrice($tenant, $subscription->stripe_price);
    }
}

<?php

namespace App\Http\Controllers;

use App\Mail\PaymentFailedMail;
use App\Mail\SubscriptionCanceledMail;
use App\Mail\SubscriptionStartedMail;
use App\Models\Plan;
use App\Models\Tenant;
use App\Services\TenantPlanSync;
use App\Support\TenantMail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Laravel\Cashier\Http\Controllers\WebhookController as CashierWebhookController;
use Symfony\Component\HttpFoundation\Response;

class WebhookController extends CashierWebhookController
{
    protected function handleCustomerSubscriptionUpdated(array $payload): ?Response
    {
        $previousStatus = $payload['data']['previous_attributes']['status'] ?? null;
        $newStatus = $payload['data']['object']['status'] ?? null;

        $response = parent::handleCustomerSubscriptionUpdated($payload);

        $tenant = $this->getUserByStripeId($payload['data']['object']['customer'] ?? null);

        if ($tenant instanceof Tenant) {
            $priceId = $payload['data']['object']['items']['data'][0]['price']['id'] ?? null;
            app(TenantPlanSync::class)->syncFromStripePrice($tenant, $priceId);
            $tenant->update(['is_active' => true]);
            $tenant->load('plan');

            if ($newStatus === 'active' && in_array($previousStatus, ['incomplete', 'trialing', 'past_due'], true)) {
                $this->queueSubscriptionStartedMail($tenant, $payload);
            }
        }

        return $response;
    }

    protected function handleCustomerSubscriptionDeleted(array $payload): Response
    {
        $response = parent::handleCustomerSubscriptionDeleted($payload);

        $tenant = $this->getUserByStripeId($payload['data']['object']['customer'] ?? null);

        if ($tenant instanceof Tenant) {
            $starter = Plan::query()->where('slug', 'starter')->first();

            $tenant->update([
                'is_active' => false,
                'plan_id' => $starter?->id ?? $tenant->plan_id,
            ]);

            $email = TenantMail::ownerEmail($tenant);
            if ($email) {
                Mail::to($email)->queue(new SubscriptionCanceledMail(
                    $tenant,
                    TenantMail::billingUrl($tenant),
                    now()->format('M j, Y'),
                ));
            }
        }

        return $response;
    }

    protected function handleInvoicePaymentFailed(array $payload): Response
    {
        $tenant = $this->getUserByStripeId($payload['data']['object']['customer'] ?? null);

        if ($tenant instanceof Tenant) {
            Log::warning('Invoice payment failed for tenant.', [
                'tenant_id' => $tenant->id,
                'invoice_id' => $payload['data']['object']['id'] ?? null,
            ]);

            $amount = isset($payload['data']['object']['amount_due'])
                ? '$'.number_format($payload['data']['object']['amount_due'] / 100, 2)
                : '—';

            $email = TenantMail::ownerEmail($tenant);
            if ($email) {
                Mail::to($email)->queue(new PaymentFailedMail(
                    $tenant,
                    $amount,
                    TenantMail::billingPortalUrl($tenant),
                ));
            }
        }

        return $this->successMethod();
    }

    protected function queueSubscriptionStartedMail(Tenant $tenant, array $payload): void
    {
        $email = TenantMail::ownerEmail($tenant);
        if (! $email) {
            return;
        }

        $periodEnd = $payload['data']['object']['current_period_end'] ?? null;
        $nextBilling = $periodEnd
            ? Carbon::createFromTimestamp($periodEnd)->format('M j, Y')
            : null;

        $price = $payload['data']['object']['items']['data'][0]['price'] ?? [];
        $interval = $price['recurring']['interval'] ?? 'month';
        $amountCents = $price['unit_amount'] ?? 0;

        Mail::to($email)->queue(new SubscriptionStartedMail(
            $tenant,
            $tenant->plan?->name ?? 'Subscription',
            '$'.number_format($amountCents / 100, 2),
            $interval === 'year' ? 'yearly' : 'monthly',
            $nextBilling,
            $tenant->pm_last_four,
        ));
    }
}

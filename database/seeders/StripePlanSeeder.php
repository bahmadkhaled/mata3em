<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;
use Stripe\StripeClient;

class StripePlanSeeder extends Seeder
{
    public function run(): void
    {
        $secret = config('cashier.secret');

        if (empty($secret)) {
            $this->command?->error('STRIPE_SECRET is not set. Add it to .env before running this seeder.');

            return;
        }

        $stripe = new StripeClient($secret);

        Plan::query()->orderBy('id')->each(function (Plan $plan) use ($stripe) {
            $product = $stripe->products->create([
                'name' => $plan->name,
                'metadata' => [
                    'plan_slug' => $plan->slug,
                ],
            ]);

            $monthly = $stripe->prices->create([
                'product' => $product->id,
                'unit_amount' => (int) round((float) $plan->price_monthly * 100),
                'currency' => config('cashier.currency', 'usd'),
                'recurring' => ['interval' => 'month'],
            ]);

            $yearly = $stripe->prices->create([
                'product' => $product->id,
                'unit_amount' => (int) round((float) $plan->price_yearly * 100),
                'currency' => config('cashier.currency', 'usd'),
                'recurring' => ['interval' => 'year'],
            ]);

            $plan->update([
                'stripe_monthly_price_id' => $monthly->id,
                'stripe_yearly_price_id' => $yearly->id,
            ]);

            $this->command?->info("Stripe prices created for {$plan->name}.");
        });
    }
}

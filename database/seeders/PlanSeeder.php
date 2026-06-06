<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Starter',
                'slug' => 'starter',
                'max_branches' => 1,
                'max_items' => 50,
                'price_monthly' => 29.00,
                'price_yearly' => 290.00,
                'features' => [
                    'menu' => true,
                    'qr' => true,
                    'analytics' => true,
                    'custom_domain' => false,
                    'white_label' => false,
                    'pdf_export' => false,
                    'max_languages' => 1,
                ],
            ],
            [
                'name' => 'Pro',
                'slug' => 'pro',
                'max_branches' => 5,
                'max_items' => 500,
                'price_monthly' => 79.00,
                'price_yearly' => 790.00,
                'features' => [
                    'menu' => true,
                    'qr' => true,
                    'analytics' => true,
                    'whatsapp' => true,
                    'custom_domain' => true,
                    'white_label' => false,
                    'pdf_export' => true,
                    'max_languages' => 3,
                ],
            ],
            [
                'name' => 'Enterprise',
                'slug' => 'enterprise',
                'max_branches' => 50,
                'max_items' => 5000,
                'price_monthly' => 199.00,
                'price_yearly' => 1990.00,
                'features' => [
                    'menu' => true,
                    'qr' => true,
                    'analytics' => true,
                    'whatsapp' => true,
                    'api' => true,
                    'custom_domain' => true,
                    'white_label' => true,
                    'pdf_export' => true,
                    'max_languages' => 3,
                ],
            ],
        ];

        foreach ($plans as $plan) {
            Plan::query()->updateOrCreate(['slug' => $plan['slug']], $plan);
        }
    }
}

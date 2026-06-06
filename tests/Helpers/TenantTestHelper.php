<?php

namespace Tests\Helpers;

use App\Models\Plan;
use App\Models\Tenant;
use App\Models\Tenant\User;

class TenantTestHelper
{
    public static function createTenant(string $slug = 'testrestaurant'): Tenant
    {
        static::destroyTenantIfExists($slug);

        $plan = Plan::firstOrCreate(
            ['slug' => 'starter'],
            [
                'name' => 'Starter',
                'price_monthly' => 29,
                'price_yearly' => 290,
                'max_branches' => 2,
                'max_items' => 50,
                'is_active' => true,
                'features' => [
                    'custom_domain' => false,
                    'white_label' => false,
                    'pdf_export' => false,
                    'max_languages' => 1,
                ],
            ]
        );

        $centralDomain = config('moviyum.central_domain', 'localhost');

        $tenant = Tenant::create([
            'id' => $slug,
            'name' => 'Test Restaurant',
            'slug' => $slug,
            'plan_id' => $plan->id,
            'is_active' => true,
        ]);

        $tenant->domains()->create([
            'domain' => $slug.'.'.$centralDomain,
        ]);

        return $tenant->fresh();
    }

    public static function createTenantUser(Tenant $tenant, string $email = 'owner@test.com'): User
    {
        return $tenant->run(function () use ($email) {
            $user = User::create([
                'name' => 'Test Owner',
                'email' => $email,
                'password' => 'password',
            ]);
            $user->forceFill(['email_verified_at' => now()])->save();

            return $user;
        });
    }

    public static function apiHeaders(string $slug = 'testrestaurant', ?string $token = null): array
    {
        $headers = [
            'X-Tenant' => $slug,
            'Accept' => 'application/json',
            'Accept-Language' => 'en',
        ];

        if ($token) {
            $headers['Authorization'] = 'Bearer '.$token;
        }

        return $headers;
    }

    public static function destroyTenantIfExists(string $slug): void
    {
        if (tenancy()->initialized) {
            tenancy()->end();
        }

        $tenant = Tenant::query()->find($slug);

        if (! $tenant) {
            return;
        }

        try {
            $manager = $tenant->database()->manager();
            if ($manager->databaseExists($tenant)) {
                $manager->deleteDatabase($tenant);
            }
        } catch (\Throwable) {
            // ignore cleanup errors in tests
        }

        $tenant->domains()->delete();
        $tenant->delete();
    }
}

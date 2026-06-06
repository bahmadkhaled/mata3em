<?php

use App\Models\Tenant\Branch;
use Tests\Helpers\TenantTestHelper;

beforeEach(function () {
    $this->tenant = TenantTestHelper::createTenant();
    $this->user = TenantTestHelper::createTenantUser($this->tenant);
    $this->token = $this->tenant->run(fn () => $this->user->createToken('test')->plainTextToken);
    $this->headers = TenantTestHelper::apiHeaders('testrestaurant', $this->token);
});

afterEach(function () {
    tenancy()->end();
    TenantTestHelper::destroyTenantIfExists('testrestaurant');
});

it('returns dashboard summary', function () {
    $this->tenant->run(fn () => Branch::create([
        'name' => ['en' => 'B1'],
        'phone' => '+1',
        'whatsapp_number' => '1',
        'is_active' => true,
        'opening_hours' => [],
    ]));

    $response = $this->getJson('/api/v1/dashboard/summary', $this->headers);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                'branches_count',
                'items_count',
                'qr_codes_count',
                'scans_today',
                'scans_week',
                'plan' => [
                    'name',
                    'max_branches',
                    'max_items',
                    'remaining_branches',
                    'remaining_items',
                ],
            ],
        ]);

    expect($response->json('data.branches_count'))->toBe(1);
});

it('requires auth for dashboard', function () {
    $this->getJson('/api/v1/dashboard/summary', TenantTestHelper::apiHeaders())
        ->assertStatus(401);
});

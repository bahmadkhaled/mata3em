<?php

use App\Models\Tenant\Analytic;
use App\Models\Tenant\Branch;
use App\Models\Tenant\Category;
use App\Models\Tenant\MenuItem;
use App\Models\Tenant\QrCode;
use Tests\Helpers\TenantTestHelper;

beforeEach(function () {
    $this->tenant = TenantTestHelper::createTenant();
    $this->headers = TenantTestHelper::apiHeaders();

    $this->tenant->run(function () {
        $this->branch = Branch::create([
            'name' => ['en' => 'Main Branch', 'ar' => 'الفرع الرئيسي'],
            'phone' => '+9611234567',
            'whatsapp_number' => '9611234567',
            'is_active' => true,
            'opening_hours' => [],
        ]);

        $this->category = Category::create([
            'branch_id' => $this->branch->id,
            'name' => ['en' => 'Burgers', 'ar' => 'برغر'],
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $this->item = MenuItem::create([
            'category_id' => $this->category->id,
            'name' => ['en' => 'Classic Burger', 'ar' => 'برغر كلاسيك'],
            'price' => 12.99,
            'is_available' => true,
            'sort_order' => 0,
        ]);

        $this->qr = QrCode::create([
            'branch_id' => $this->branch->id,
            'label' => 'Table 1',
            'token' => 'test-token-123',
            'scans_count' => 0,
        ]);
    });
});

afterEach(function () {
    tenancy()->end();
    TenantTestHelper::destroyTenantIfExists('testrestaurant');
});

it('returns menu data for valid token', function () {
    $response = $this->getJson('/api/v1/menu/test-token-123', $this->headers);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                'qr' => ['id', 'label', 'token', 'menu_url'],
                'branch' => ['id', 'name', 'phone', 'is_active'],
                'categories',
                'tenant',
            ],
        ]);
});

it('returns 404 for invalid token', function () {
    $this->getJson('/api/v1/menu/invalid-token', $this->headers)
        ->assertStatus(404);
});

it('returns 404 for inactive branch', function () {
    $this->tenant->run(fn () => $this->branch->update(['is_active' => false]));

    $this->getJson('/api/v1/menu/test-token-123', $this->headers)
        ->assertStatus(404);
});

it('increments scan count on menu fetch', function () {
    $this->getJson('/api/v1/menu/test-token-123', $this->headers);

    $scans = $this->tenant->run(fn () => $this->qr->fresh()->scans_count);
    expect($scans)->toBe(1);
});

it('tracks analytics events', function () {
    $this->postJson('/api/v1/track', [
        'token' => 'test-token-123',
        'event' => 'whatsapp_click',
    ], $this->headers)->assertStatus(200);

    $count = $this->tenant->run(
        fn () => Analytic::where('event', 'whatsapp_click')->count()
    );
    expect($count)->toBe(1);
});

it('rejects invalid event type', function () {
    $this->postJson('/api/v1/track', [
        'token' => 'test-token-123',
        'event' => 'invalid_event',
    ], $this->headers)->assertStatus(422);
});

it('returns translated name based on Accept-Language header', function () {
    $response = $this->getJson(
        '/api/v1/menu/test-token-123',
        array_merge($this->headers, ['Accept-Language' => 'ar'])
    );

    $response->assertStatus(200);
    $branchName = $response->json('data.branch.name');
    expect($branchName)->toBe('الفرع الرئيسي');
});

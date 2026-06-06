<?php

use App\Models\Tenant\Branch;
use App\Models\Tenant\Category;
use App\Models\Tenant\MenuItem;
use Tests\Helpers\TenantTestHelper;

beforeEach(function () {
    $this->tenant = TenantTestHelper::createTenant();
    $this->user = TenantTestHelper::createTenantUser($this->tenant);
    $this->token = $this->tenant->run(fn () => $this->user->createToken('test')->plainTextToken);
    $this->headers = TenantTestHelper::apiHeaders('testrestaurant', $this->token);

    $this->tenant->run(function () {
        $this->branch = Branch::create([
            'name' => ['en' => 'Test Branch'],
            'phone' => '+1',
            'whatsapp_number' => '1',
            'is_active' => true,
            'opening_hours' => [],
        ]);
        $this->category = Category::create([
            'branch_id' => $this->branch->id,
            'name' => ['en' => 'Burgers'],
            'is_active' => true,
            'sort_order' => 0,
        ]);
    });
});

afterEach(function () {
    tenancy()->end();
    TenantTestHelper::destroyTenantIfExists('testrestaurant');
});

it('creates a menu item', function () {
    $response = $this->postJson('/api/v1/items', [
        'category_id' => $this->category->id,
        'name' => ['en' => 'Classic Burger'],
        'price' => 12.99,
    ], $this->headers);

    $response->assertStatus(201)
        ->assertJsonPath('data.name', 'Classic Burger')
        ->assertJsonPath('data.price', 12.99);
});

it('lists items filtered by category', function () {
    $this->tenant->run(function () {
        MenuItem::create([
            'category_id' => $this->category->id,
            'name' => ['en' => 'Item 1'],
            'price' => 5,
            'is_available' => true,
            'sort_order' => 0,
        ]);
        MenuItem::create([
            'category_id' => $this->category->id,
            'name' => ['en' => 'Item 2'],
            'price' => 8,
            'is_available' => true,
            'sort_order' => 1,
        ]);
    });

    $this->getJson('/api/v1/items?category_id='.$this->category->id, $this->headers)
        ->assertStatus(200)
        ->assertJsonCount(2, 'data');
});

it('toggles item availability', function () {
    $item = $this->tenant->run(fn () => MenuItem::create([
        'category_id' => $this->category->id,
        'name' => ['en' => 'Burger'],
        'price' => 10,
        'is_available' => true,
        'sort_order' => 0,
    ]));

    $this->patchJson('/api/v1/items/'.$item->id.'/toggle', [], $this->headers)
        ->assertStatus(200);

    $available = $this->tenant->run(fn () => $item->fresh()->is_available);
    expect($available)->toBeFalse();
});

it('reorders items', function () {
    [$item1, $item2] = $this->tenant->run(function () {
        return [
            MenuItem::create([
                'category_id' => $this->category->id,
                'name' => ['en' => 'A'],
                'price' => 1,
                'is_available' => true,
                'sort_order' => 0,
            ]),
            MenuItem::create([
                'category_id' => $this->category->id,
                'name' => ['en' => 'B'],
                'price' => 1,
                'is_available' => true,
                'sort_order' => 1,
            ]),
        ];
    });

    $this->patchJson('/api/v1/items/reorder', [
        'ids' => [$item2->id, $item1->id],
    ], $this->headers)->assertStatus(200);

    $orders = $this->tenant->run(fn () => [
        $item2->fresh()->sort_order,
        $item1->fresh()->sort_order,
    ]);
    expect($orders[0])->toBe(0);
    expect($orders[1])->toBe(1);
});

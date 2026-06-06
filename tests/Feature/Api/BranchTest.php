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

it('returns empty branch list', function () {
    $this->getJson('/api/v1/branches', $this->headers)
        ->assertStatus(200)
        ->assertJsonPath('data', []);
});

it('creates a branch', function () {
    $response = $this->postJson('/api/v1/branches', [
        'name' => ['en' => 'Beirut Branch', 'ar' => 'فرع بيروت'],
        'phone' => '+9611234567',
        'whatsapp_number' => '9611234567',
    ], $this->headers);

    $response->assertStatus(201)
        ->assertJsonPath('data.name', 'Beirut Branch');

    $count = $this->tenant->run(fn () => Branch::count());
    expect($count)->toBe(1);
});

it('validates required fields on create', function () {
    $this->postJson('/api/v1/branches', [], $this->headers)
        ->assertStatus(422)
        ->assertJsonStructure(['errors' => ['name.en']]);
});

it('updates a branch', function () {
    $branch = $this->tenant->run(fn () => Branch::create([
        'name' => ['en' => 'Old Name'],
        'phone' => '+9611111111',
        'whatsapp_number' => '9611111111',
        'is_active' => true,
        'opening_hours' => [],
    ]));

    $this->putJson('/api/v1/branches/'.$branch->id, [
        'name' => ['en' => 'New Name'],
        'phone' => '+9611111111',
        'whatsapp_number' => '9611111111',
    ], $this->headers)->assertStatus(200)
        ->assertJsonPath('data.name', 'New Name');
});

it('deletes a branch', function () {
    $branch = $this->tenant->run(fn () => Branch::create([
        'name' => ['en' => 'To Delete'],
        'phone' => '+9611111111',
        'whatsapp_number' => '9611111111',
        'is_active' => true,
        'opening_hours' => [],
    ]));

    $this->deleteJson('/api/v1/branches/'.$branch->id, [], $this->headers)
        ->assertStatus(200);

    $count = $this->tenant->run(fn () => Branch::count());
    expect($count)->toBe(0);
});

it('toggles branch active state', function () {
    $branch = $this->tenant->run(fn () => Branch::create([
        'name' => ['en' => 'Active Branch'],
        'phone' => '+9611111111',
        'whatsapp_number' => '9611111111',
        'is_active' => true,
        'opening_hours' => [],
    ]));

    $this->patchJson('/api/v1/branches/'.$branch->id.'/toggle', [], $this->headers)
        ->assertStatus(200);

    $isActive = $this->tenant->run(fn () => $branch->fresh()->is_active);
    expect($isActive)->toBeFalse();
});

it('enforces plan limit on branch creation', function () {
    $this->tenant->run(function () {
        Branch::create([
            'name' => ['en' => 'B1'],
            'phone' => '+1',
            'whatsapp_number' => '1',
            'is_active' => true,
            'opening_hours' => [],
        ]);
        Branch::create([
            'name' => ['en' => 'B2'],
            'phone' => '+1',
            'whatsapp_number' => '1',
            'is_active' => true,
            'opening_hours' => [],
        ]);
    });

    $this->postJson('/api/v1/branches', [
        'name' => ['en' => 'Over Limit'],
        'phone' => '+9611234567',
        'whatsapp_number' => '9611234567',
    ], $this->headers)->assertStatus(403);
});

it('requires authentication', function () {
    $this->getJson('/api/v1/branches', TenantTestHelper::apiHeaders())
        ->assertStatus(401);
});

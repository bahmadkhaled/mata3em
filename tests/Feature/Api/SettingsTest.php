<?php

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

it('returns settings', function () {
    $this->getJson('/api/v1/settings', $this->headers)
        ->assertStatus(200)
        ->assertJsonStructure([
            'data' => ['name', 'default_locale', 'brand_color', 'plan'],
        ]);
});

it('updates brand color', function () {
    $this->putJson('/api/v1/settings', ['brand_color' => '#ff6600'], $this->headers)
        ->assertStatus(200);

    $this->getJson('/api/v1/settings', $this->headers)
        ->assertJsonPath('data.brand_color', '#ff6600');
});

it('rejects invalid hex color', function () {
    $this->putJson('/api/v1/settings', ['brand_color' => 'notacolor'], $this->headers)
        ->assertStatus(422);
});

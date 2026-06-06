<?php

use Tests\Helpers\TenantTestHelper;

beforeEach(function () {
    $this->tenant = TenantTestHelper::createTenant();
    $this->user = TenantTestHelper::createTenantUser($this->tenant);
    $this->headers = TenantTestHelper::apiHeaders();
});

afterEach(function () {
    tenancy()->end();
    TenantTestHelper::destroyTenantIfExists('testrestaurant');
});

it('requires X-Tenant header', function () {
    $response = $this->postJson('/api/v1/auth/login', [
        'email' => 'owner@test.com',
        'password' => 'password',
        'device_name' => 'test',
    ]);

    $response->assertStatus(400)
        ->assertJson(['success' => false]);
});

it('returns 401 for wrong password', function () {
    $response = $this->postJson('/api/v1/auth/login', [
        'email' => 'owner@test.com',
        'password' => 'wrongpassword',
        'device_name' => 'test',
    ], $this->headers);

    $response->assertStatus(401)
        ->assertJson(['success' => false]);
});

it('returns token on valid login', function () {
    $response = $this->postJson('/api/v1/auth/login', [
        'email' => 'owner@test.com',
        'password' => 'password',
        'device_name' => 'test-device',
    ], $this->headers);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'data' => [
                'token',
                'user' => ['id', 'name', 'email'],
                'tenant' => ['name', 'slug', 'plan_name'],
            ],
        ]);
});

it('returns user on GET /auth/me', function () {
    $token = $this->tenant->run(fn () => $this->user->createToken('test')->plainTextToken);

    $response = $this->getJson(
        '/api/v1/auth/me',
        TenantTestHelper::apiHeaders('testrestaurant', $token)
    );

    $response->assertStatus(200)
        ->assertJsonPath('data.user.email', 'owner@test.com');
});

it('logs out and invalidates token', function () {
    config(['sanctum.guard' => []]);

    $login = $this->postJson('/api/v1/auth/login', [
        'email' => 'owner@test.com',
        'password' => 'password',
        'device_name' => 'test',
    ], $this->headers);

    $token = $login->json('data.token');
    $headers = TenantTestHelper::apiHeaders('testrestaurant', $token);

    $this->postJson('/api/v1/auth/logout', [], $headers)->assertStatus(200);

    $remaining = $this->tenant->run(
        fn () => \App\Models\Tenant\PersonalAccessToken::query()->count()
    );
    expect($remaining)->toBe(0);

    $stillValid = $this->tenant->run(
        fn () => \App\Models\Tenant\PersonalAccessToken::findToken($token)
    );
    expect($stillValid)->toBeNull();

    $this->app['auth']->forgetGuards();

    $this->getJson('/api/v1/auth/me', $headers)->assertStatus(401);
});

it('rejects unverified email login', function () {
    $this->tenant->run(function () {
        $this->user->forceFill(['email_verified_at' => null])->save();
    });

    $response = $this->postJson('/api/v1/auth/login', [
        'email' => 'owner@test.com',
        'password' => 'password',
        'device_name' => 'test',
    ], $this->headers);

    $response->assertStatus(403);
});

<?php

use App\Models\Tenant\Analytic;
use App\Models\Tenant\Branch;
use App\Models\Tenant\QrCode;
use Tests\Helpers\TenantTestHelper;

beforeEach(function () {
    $this->tenant = TenantTestHelper::createTenant();
    $this->user = TenantTestHelper::createTenantUser($this->tenant);
    $this->token = $this->tenant->run(fn () => $this->user->createToken('test')->plainTextToken);
    $this->headers = TenantTestHelper::apiHeaders('testrestaurant', $this->token);

    $this->branch = $this->tenant->run(fn () => Branch::create([
        'name' => ['en' => 'Branch'],
        'phone' => '+1',
        'whatsapp_number' => '1',
        'is_active' => true,
        'opening_hours' => [],
    ]));
});

afterEach(function () {
    tenancy()->end();
    TenantTestHelper::destroyTenantIfExists('testrestaurant');
});

it('generates a QR code with unique token', function () {
    $response = $this->postJson('/api/v1/qr-codes', [
        'label' => 'Table 1',
        'branch_id' => $this->branch->id,
    ], $this->headers);

    $response->assertStatus(201)
        ->assertJsonStructure(['data' => ['id', 'label', 'token', 'menu_url']]);

    $token = $response->json('data.token');
    $exists = $this->tenant->run(fn () => QrCode::where('token', $token)->exists());
    expect($exists)->toBeTrue();
});

it('lists QR codes by branch', function () {
    $this->tenant->run(function () {
        QrCode::create([
            'branch_id' => $this->branch->id,
            'label' => 'T1',
            'token' => 'abc123',
            'scans_count' => 0,
        ]);
        QrCode::create([
            'branch_id' => $this->branch->id,
            'label' => 'T2',
            'token' => 'def456',
            'scans_count' => 0,
        ]);
    });

    $this->getJson('/api/v1/qr-codes?branch_id='.$this->branch->id, $this->headers)
        ->assertStatus(200)
        ->assertJsonCount(2, 'data');
});

it('deletes a QR code', function () {
    $qr = $this->tenant->run(fn () => QrCode::create([
        'branch_id' => $this->branch->id,
        'label' => 'T1',
        'token' => 'tok1',
        'scans_count' => 0,
    ]));

    $this->deleteJson('/api/v1/qr-codes/'.$qr->id, [], $this->headers)
        ->assertStatus(200);

    $count = $this->tenant->run(fn () => QrCode::count());
    expect($count)->toBe(0);
});

it('returns analytics summary', function () {
    $this->tenant->run(function () {
        $qr = QrCode::create([
            'branch_id' => $this->branch->id,
            'label' => 'T1',
            'token' => 'tok1',
            'scans_count' => 5,
        ]);
        Analytic::create([
            'branch_id' => $this->branch->id,
            'qr_code_id' => $qr->id,
            'event' => 'scan',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'test',
        ]);
        Analytic::create([
            'branch_id' => $this->branch->id,
            'qr_code_id' => $qr->id,
            'event' => 'view',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'test',
        ]);
        Analytic::create([
            'branch_id' => $this->branch->id,
            'qr_code_id' => $qr->id,
            'event' => 'whatsapp_click',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'test',
        ]);
    });

    $response = $this->getJson('/api/v1/analytics/summary?range=30', $this->headers);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                'scans',
                'views',
                'whatsapp_clicks',
                'click_through_rate',
                'chart_data',
                'top_qr_codes',
            ],
        ]);

    expect($response->json('data.scans'))->toBe(1);
    expect($response->json('data.whatsapp_clicks'))->toBe(1);
});

<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Responses\ApiResponse;
use App\Models\Tenant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $tenant = tenant();
        $tenant?->loadMissing('plan');

        return ApiResponse::success([
            'name' => $tenant->name,
            'phone' => $tenant->getAttribute('phone'),
            'whatsapp' => $tenant->getAttribute('whatsapp_number'),
            'default_locale' => $tenant->getAttribute('default_locale') ?? 'en',
            'brand_color' => $tenant->getAttribute('brand_color') ?? '#f97316',
            'white_label' => (bool) ($tenant->getAttribute('white_label') ?? false),
            'logo_url' => $tenant->logo ? asset('storage/'.$tenant->logo) : null,
            'plan' => [
                'name' => $tenant->plan?->name ?? 'Starter',
                'max_branches' => $tenant->plan?->max_branches ?? 1,
                'max_items' => $tenant->plan?->max_items ?? 50,
            ],
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'whatsapp' => ['nullable', 'string', 'max:50'],
            'default_locale' => ['nullable', 'in:en,ar,fr'],
            'brand_color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        $tenant = tenant();

        if (! empty($validated['name'])) {
            $tenant->name = $validated['name'];
        }
        if (array_key_exists('phone', $validated)) {
            $tenant->put('phone', $validated['phone']);
        }
        if (array_key_exists('whatsapp', $validated)) {
            $tenant->put('whatsapp_number', $validated['whatsapp']);
        }
        if (! empty($validated['default_locale'])) {
            $tenant->put('default_locale', $validated['default_locale']);
        }
        if (! empty($validated['brand_color'])) {
            $tenant->put('brand_color', $validated['brand_color']);
        }

        $tenant->save();

        return ApiResponse::success(null, 'Settings updated');
    }

    public function uploadLogo(Request $request): JsonResponse
    {
        $request->validate([
            'logo' => ['required', 'image', 'max:2048'],
        ]);

        $tenantId = tenant()->id;
        tenancy()->end();

        $centralTenant = Tenant::query()->findOrFail($tenantId);
        $path = $request->file('logo')->store('logos', 'public');
        $centralTenant->update(['logo' => $path]);

        $logoUrl = asset('storage/'.$path);

        tenancy()->initialize($centralTenant);

        return ApiResponse::success(['logo_url' => $logoUrl], 'Logo updated');
    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TenantSummaryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $tenant = $this->resource;
        $logo = $tenant->logo ?? null;

        return [
            'name' => $tenant->name,
            'slug' => $tenant->id,
            'logo_url' => $logo ? asset('storage/'.$logo) : null,
            'brand_color' => $tenant->getAttribute('brand_color') ?? '#f97316',
            'default_locale' => $tenant->getAttribute('default_locale') ?? 'en',
            'plan_name' => $tenant->plan?->name ?? 'Starter',
            'white_label' => (bool) ($tenant->getAttribute('white_label') ?? false),
        ];
    }
}

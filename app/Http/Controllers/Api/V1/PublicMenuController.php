<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\BranchResource;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\QrCodeResource;
use App\Http\Resources\TenantSummaryResource;
use App\Http\Responses\ApiResponse;
use App\Models\Tenant\Analytic;
use App\Models\Tenant\Branch;
use App\Models\Tenant\QrCode;
use Illuminate\Http\JsonResponse;

class PublicMenuController extends Controller
{
    public function show(string $token): JsonResponse
    {
        $qr = QrCode::query()->where('token', $token)->firstOrFail();

        $branch = Branch::query()
            ->with([
                'categories' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order'),
                'categories.menuItems' => fn ($q) => $q->where('is_available', true)->orderBy('sort_order'),
                'categories.menuItems.media',
            ])
            ->findOrFail($qr->branch_id);

        if (! $branch->is_active) {
            return ApiResponse::notFound('This menu is not available');
        }

        Analytic::query()->create([
            'branch_id' => $branch->id,
            'qr_code_id' => $qr->id,
            'event' => 'scan',
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        $qr->increment('scans_count');

        $tenant = tenant();
        $tenant?->loadMissing('plan');

        return ApiResponse::success([
            'qr' => new QrCodeResource($qr),
            'branch' => new BranchResource($branch),
            'categories' => CategoryResource::collection($branch->categories),
            'tenant' => new TenantSummaryResource($tenant),
        ]);
    }
}

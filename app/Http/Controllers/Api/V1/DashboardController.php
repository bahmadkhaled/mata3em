<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Responses\ApiResponse;
use App\Models\Tenant\Analytic;
use App\Models\Tenant\Branch;
use App\Models\Tenant\MenuItem;
use App\Models\Tenant\QrCode;
use App\Services\PlanLimits;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function summary(Request $request): JsonResponse
    {
        $tenant = tenant();
        $tenant?->loadMissing('plan');
        $planLimits = app(PlanLimits::class);

        return ApiResponse::success([
            'branches_count' => Branch::query()->count(),
            'items_count' => MenuItem::query()->count(),
            'qr_codes_count' => QrCode::query()->count(),
            'scans_today' => Analytic::query()->where('event', 'scan')->whereDate('created_at', today())->count(),
            'scans_week' => Analytic::query()->where('event', 'scan')->where('created_at', '>=', now()->subDays(7))->count(),
            'plan' => [
                'name' => $tenant->plan?->name ?? 'Starter',
                'max_branches' => $planLimits->maxBranches(),
                'max_items' => $planLimits->maxItems(),
                'remaining_branches' => $planLimits->remainingBranches(),
                'remaining_items' => $planLimits->remainingItems(),
            ],
        ]);
    }
}

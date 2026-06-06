<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\Analytic;
use App\Models\Tenant\Branch;
use App\Models\Tenant\MenuItem;
use App\Models\Tenant\QrCode;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $onboardingComplete = (bool) (tenant('onboarding_completed') ?? false);

        return view('tenant.dashboard', [
            'title' => 'Dashboard',
            'branchesCount' => Branch::query()->count(),
            'itemsCount' => MenuItem::query()->count(),
            'qrCodesCount' => QrCode::query()->count(),
            'scansToday' => Analytic::query()
                ->where('event', 'scan')
                ->whereDate('created_at', today())
                ->count(),
            'onboardingComplete' => $onboardingComplete,
            'hasBranch' => Branch::query()->exists(),
            'hasItem' => MenuItem::query()->exists(),
            'hasQr' => QrCode::query()->exists(),
        ]);
    }

    public function chartData(): JsonResponse
    {
        $rows = Analytic::query()
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as total'))
            ->where('event', 'scan')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get();

        $labels = [];
        $data = [];

        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i)->toDateString();
            $labels[] = now()->subDays($i)->format('D');
            $data[] = (int) ($rows->firstWhere('date', $day)?->total ?? 0);
        }

        return response()->json([
            'labels' => $labels,
            'data' => $data,
        ]);
    }
}

<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Responses\ApiResponse;
use App\Models\Tenant\Analytic;
use App\Models\Tenant\QrCode;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function summary(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'range' => ['nullable', 'in:7,30,month'],
        ]);

        $range = $validated['range'] ?? '30';

        $query = Analytic::query();

        if ($range === 'month') {
            $query->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year);
        } else {
            $query->where('created_at', '>=', now()->subDays((int) $range));
        }

        $scans = (clone $query)->where('event', 'scan')->count();
        $views = (clone $query)->where('event', 'view')->count();
        $waClicks = (clone $query)->where('event', 'whatsapp_click')->count();
        $ctr = $views > 0 ? round($waClicks / $views * 100, 1) : 0;

        $days = $range === 'month' ? now()->daysInMonth : (int) $range;
        $chartData = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $chartData[] = [
                'date' => now()->subDays($i)->format('M d'),
                'scans' => Analytic::query()->where('event', 'scan')->whereDate('created_at', $date)->count(),
            ];
        }

        $topQr = QrCode::query()
            ->withCount(['analytics as scan_count' => fn ($q) => $q->where('event', 'scan')])
            ->orderByDesc('scan_count')
            ->take(5)
            ->get();

        return ApiResponse::success([
            'scans' => $scans,
            'views' => $views,
            'whatsapp_clicks' => $waClicks,
            'click_through_rate' => $ctr,
            'chart_data' => $chartData,
            'top_qr_codes' => $topQr->map(fn ($q) => [
                'label' => $q->label,
                'scans' => (int) $q->scan_count,
            ]),
        ]);
    }
}

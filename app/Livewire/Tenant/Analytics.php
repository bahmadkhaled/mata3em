<?php

namespace App\Livewire\Tenant;

use App\Models\Tenant\Analytic;
use App\Models\Tenant\QrCode;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.tenant', ['title' => 'Analytics'])]
class Analytics extends Component
{
    public string $range = '7';

    public function updatedRange(): void
    {
        $this->dispatch('chart-updated', chart: $this->getChartData());
    }

    protected function rangeStart(): Carbon
    {
        return match ($this->range) {
            '30' => now()->subDays(30)->startOfDay(),
            'month' => now()->startOfMonth(),
            default => now()->subDays(7)->startOfDay(),
        };
    }

    protected function scansQuery()
    {
        return Analytic::query()
            ->where('event', 'scan')
            ->where('created_at', '>=', $this->rangeStart());
    }

    public function getChartData(): array
    {
        $start = $this->rangeStart();

        $rows = Analytic::query()
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as total'))
            ->where('event', 'scan')
            ->where('created_at', '>=', $start)
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get();

        $labels = [];
        $data = [];
        $cursor = $start->copy();

        while ($cursor->lte(now()->startOfDay())) {
            $key = $cursor->toDateString();
            $labels[] = $cursor->format('M d');
            $data[] = (int) ($rows->firstWhere('date', $key)?->total ?? 0);
            $cursor->addDay();
        }

        return compact('labels', 'data');
    }

    public function render()
    {
        $start = $this->rangeStart();

        $scans = $this->scansQuery()->count();
        $views = Analytic::query()->where('event', 'view')->where('created_at', '>=', $start)->count();
        $whatsappClicks = Analytic::query()->where('event', 'whatsapp_click')->where('created_at', '>=', $start)->count();
        $whatsappRate = $views > 0 ? round(($whatsappClicks / $views) * 100, 1) : 0;

        $topQr = QrCode::query()
            ->with('branch')
            ->orderByDesc('scans_count')
            ->limit(10)
            ->get();

        return view('livewire.tenant.analytics', [
            'scans' => $scans,
            'views' => $views,
            'whatsappClicks' => $whatsappClicks,
            'whatsappRate' => $whatsappRate,
            'topQr' => $topQr,
            'chartData' => $this->getChartData(),
        ]);
    }
}

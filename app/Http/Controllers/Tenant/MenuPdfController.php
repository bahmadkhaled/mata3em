<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\Branch;
use App\Services\PlanLimits;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class MenuPdfController extends Controller
{
    public function export(Request $request, ?int $branchId = null): Response
    {
        if (! app(PlanLimits::class)->canExportPdf()) {
            abort(403, 'PDF export requires Pro or Enterprise plan.');
        }

        $data = $this->buildData($branchId);
        $branch = $data['branch'];

        $pdf = Pdf::loadView('tenant.menu.pdf', $data)
            ->setPaper('a4', 'portrait')
            ->setOption('dpi', 150)
            ->setOption('defaultFont', 'DejaVu Sans')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isRemoteEnabled', true);

        $slug = 'branch-'.$branch->id;

        return $pdf->download("menu-{$slug}.pdf");
    }

    public function preview(Request $request, int $branchId): Response
    {
        if (! app(PlanLimits::class)->canExportPdf()) {
            abort(403);
        }

        $data = $this->buildData($branchId);

        $pdf = Pdf::loadView('tenant.menu.pdf', $data)
            ->setPaper('a4', 'portrait')
            ->setOption('dpi', 150)
            ->setOption('defaultFont', 'DejaVu Sans')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isRemoteEnabled', true);

        return $pdf->stream('menu-preview.pdf');
    }

    /**
     * @return array<string, mixed>
     */
    protected function buildData(?int $branchId): array
    {
        $branch = Branch::query()
            ->when($branchId, fn ($q) => $q->whereKey($branchId))
            ->when(! $branchId, fn ($q) => $q->orderBy('id'))
            ->with([
                'categories' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order'),
                'categories.menuItems' => fn ($q) => $q->where('is_available', true)->orderBy('sort_order'),
                'categories.menuItems.media',
            ])
            ->firstOrFail();

        $tenant = tenant();
        $locale = tenant('default_locale') ?? 'en';
        $brandColor = tenant('brand_color') ?? '#f97316';
        $isWhiteLabel = app(PlanLimits::class)->canWhiteLabel();

        $logoUrl = null;
        if ($tenant->logo) {
            $path = storage_path('app/public/'.$tenant->logo);
            if (file_exists($path)) {
                $mime = mime_content_type($path) ?: 'image/png';
                $logoUrl = 'data:'.$mime.';base64,'.base64_encode(file_get_contents($path));
            } else {
                $logoUrl = asset('storage/'.$tenant->logo);
            }
        }

        $itemImages = [];
        foreach ($branch->categories as $category) {
            foreach ($category->menuItems as $item) {
                $media = $item->getFirstMedia('images');
                if (! $media) {
                    continue;
                }
                $path = $media->getPath();
                if (file_exists($path)) {
                    $mime = $media->mime_type ?? 'image/jpeg';
                    $itemImages[$item->id] = 'data:'.$mime.';base64,'.base64_encode(file_get_contents($path));
                } else {
                    $itemImages[$item->id] = $item->getFirstMediaUrl('images', 'thumb');
                }
            }
        }

        return [
            'branch' => $branch,
            'tenant' => $tenant,
            'locale' => $locale,
            'brandColor' => $brandColor,
            'isWhiteLabel' => $isWhiteLabel,
            'logoUrl' => $logoUrl,
            'itemImages' => $itemImages,
        ];
    }
}

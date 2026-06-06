<?php

namespace App\Http\Controllers;

use App\Models\Tenant\Analytic;
use App\Models\Tenant\Branch;
use App\Models\Tenant\QrCode;
use App\Services\PlanLimits;
use App\Support\MenuLocale;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class PublicMenuController extends Controller
{
    public function showDefault(Request $request): View
    {
        $branches = Branch::query()->where('is_active', true)->orderBy('id')->get();

        if ($branches->isEmpty()) {
            throw new NotFoundHttpException();
        }

        if ($branches->count() === 1) {
            $qrCode = QrCode::query()->where('branch_id', $branches->first()->id)->latest()->first();

            if ($qrCode) {
                return $this->show($request, $qrCode->token);
            }
        }

        return view('public.branch-selector', [
            'branches' => $branches,
            'tenant' => tenant(),
        ]);
    }

    public function show(Request $request, string $branch_token): View
    {
        $qrCode = QrCode::query()->where('token', $branch_token)->firstOrFail();

        $branch = Branch::query()
            ->with([
                'categories' => fn ($q) => $q
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->with(['menuItems' => fn ($q) => $q
                        ->where('is_available', true)
                        ->orderBy('sort_order')
                        ->with('media'),
                    ]),
            ])
            ->findOrFail($qrCode->branch_id);

        if (! $branch->is_active) {
            throw new NotFoundHttpException();
        }

        Analytic::query()->create([
            'branch_id' => $branch->id,
            'qr_code_id' => $qrCode->id,
            'event' => 'view',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $locale = MenuLocale::resolve($request);
        $brandColor = tenant('brand_color') ?? '#f97316';
        $tenant = tenant();
        $planLimits = app(PlanLimits::class);
        $isWhiteLabel = $planLimits->canWhiteLabel();
        $logoUrl = $tenant->logo ? asset('storage/'.$tenant->logo) : null;
        $availableLocales = MenuLocale::availableForBranch($branch);

        return view('public.menu', [
            'branch' => $branch,
            'qrCode' => $qrCode,
            'qrToken' => $branch_token,
            'tenant' => $tenant,
            'locale' => $locale,
            'availableLocales' => $availableLocales,
            'brandColor' => $brandColor,
            'isWhiteLabel' => $isWhiteLabel,
            'logoUrl' => $logoUrl,
        ]);
    }

    public function trackWhatsapp(Request $request, string $branch_token): \Illuminate\Http\JsonResponse
    {
        $qrCode = QrCode::query()->where('token', $branch_token)->firstOrFail();

        Analytic::query()->create([
            'branch_id' => $qrCode->branch_id,
            'qr_code_id' => $qrCode->id,
            'event' => 'whatsapp_click',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json(['ok' => true]);
    }
}

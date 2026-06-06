<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Responses\ApiResponse;
use App\Models\Tenant\Analytic;
use App\Models\Tenant\QrCode;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TrackController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'event' => ['required', 'in:view,whatsapp_click'],
        ]);

        $qr = QrCode::query()->where('token', $validated['token'])->firstOrFail();

        Analytic::query()->create([
            'branch_id' => $qr->branch_id,
            'qr_code_id' => $qr->id,
            'event' => $validated['event'],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return ApiResponse::success(null, 'Tracked');
    }
}

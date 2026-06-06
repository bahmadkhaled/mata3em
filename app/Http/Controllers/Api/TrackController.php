<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tenant\Analytic;
use App\Models\Tenant\QrCode;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TrackController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'event' => ['required', 'string', 'in:whatsapp_click,view,scan'],
        ]);

        $qrCode = QrCode::query()->where('token', $validated['token'])->first();

        if (! $qrCode) {
            return response()->json(['ok' => false], 404);
        }

        Analytic::query()->create([
            'branch_id' => $qrCode->branch_id,
            'qr_code_id' => $qrCode->id,
            'event' => $validated['event'],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json(['ok' => true]);
    }
}

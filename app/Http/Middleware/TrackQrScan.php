<?php

namespace App\Http\Middleware;

use App\Models\Tenant\Analytic;
use App\Models\Tenant\QrCode;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackQrScan
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->route('branch_token');

        if ($token) {
            $qrCode = QrCode::query()->where('token', $token)->first();

            if ($qrCode) {
                $qrCode->increment('scans_count');

                Analytic::query()->create([
                    'branch_id' => $qrCode->branch_id,
                    'qr_code_id' => $qrCode->id,
                    'event' => 'scan',
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ]);
            }
        }

        return $next($request);
    }
}

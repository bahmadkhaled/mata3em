<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\QrCodeResource;
use App\Http\Responses\ApiResponse;
use App\Models\Tenant\QrCode;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class QrCodeController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = QrCode::query()->orderByDesc('created_at');

        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->integer('branch_id'));
        }

        return ApiResponse::success(QrCodeResource::collection($query->get()));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'branch_id' => ['required', 'exists:branches,id'],
        ]);

        $qr = QrCode::query()->create([
            'branch_id' => $validated['branch_id'],
            'label' => $validated['label'],
            'token' => Str::random(12),
            'scans_count' => 0,
        ]);

        return ApiResponse::success(new QrCodeResource($qr), null, 201);
    }

    public function show(int $id): JsonResponse
    {
        return ApiResponse::success(new QrCodeResource(QrCode::query()->findOrFail($id)));
    }

    public function destroy(int $id): JsonResponse
    {
        QrCode::query()->findOrFail($id)->delete();

        return ApiResponse::success(null, 'QR code deleted');
    }
}

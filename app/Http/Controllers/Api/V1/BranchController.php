<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\BranchResource;
use App\Http\Responses\ApiResponse;
use App\Models\Tenant\Branch;
use App\Services\PlanLimits;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index(): JsonResponse
    {
        return ApiResponse::success(
            BranchResource::collection(Branch::query()->orderBy('created_at')->get())
        );
    }

    public function store(Request $request): JsonResponse
    {
        if (! app(PlanLimits::class)->canAddBranch()) {
            return ApiResponse::error('Branch limit reached. Upgrade your plan.', [], 403);
        }

        $validated = $request->validate([
            'name' => ['required', 'array'],
            'name.en' => ['required', 'string', 'min:2'],
            'phone' => ['required', 'string', 'max:50'],
            'whatsapp_number' => ['required', 'string', 'max:50'],
            'address' => ['nullable', 'array'],
            'google_maps_url' => ['nullable', 'url'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'opening_hours' => ['nullable', 'array'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $branch = new Branch;
        $branch->setTranslations('name', $validated['name']);
        if (! empty($validated['address'])) {
            $branch->setTranslations('address', $validated['address']);
        }
        $branch->fill(collect($validated)->except(['name', 'address'])->all());
        $branch->save();

        return ApiResponse::success(new BranchResource($branch), null, 201);
    }

    public function show(int $id): JsonResponse
    {
        return ApiResponse::success(new BranchResource(Branch::query()->findOrFail($id)));
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $branch = Branch::query()->findOrFail($id);

        $validated = $request->validate([
            'name' => ['sometimes', 'array'],
            'name.en' => ['sometimes', 'string', 'min:2'],
            'phone' => ['sometimes', 'string', 'max:50'],
            'whatsapp_number' => ['sometimes', 'string', 'max:50'],
            'address' => ['nullable', 'array'],
            'google_maps_url' => ['nullable', 'url'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'opening_hours' => ['nullable', 'array'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if (isset($validated['name'])) {
            $branch->setTranslations('name', $validated['name']);
        }
        if (array_key_exists('address', $validated) && $validated['address']) {
            $branch->setTranslations('address', $validated['address']);
        }
        $branch->fill(collect($validated)->except(['name', 'address'])->all());
        $branch->save();

        return ApiResponse::success(new BranchResource($branch));
    }

    public function destroy(int $id): JsonResponse
    {
        Branch::query()->findOrFail($id)->delete();

        return ApiResponse::success(null, 'Branch deleted');
    }

    public function toggle(int $id): JsonResponse
    {
        $branch = Branch::query()->findOrFail($id);
        $branch->update(['is_active' => ! $branch->is_active]);

        return ApiResponse::success(new BranchResource($branch));
    }
}

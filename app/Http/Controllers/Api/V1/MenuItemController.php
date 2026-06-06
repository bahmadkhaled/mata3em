<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\MenuItemResource;
use App\Http\Responses\ApiResponse;
use App\Models\Tenant\MenuItem;
use App\Services\PlanLimits;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = MenuItem::query()->with('media')->orderBy('sort_order');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        return ApiResponse::success(MenuItemResource::collection($query->get()));
    }

    public function store(Request $request): JsonResponse
    {
        if (! app(PlanLimits::class)->canAddItem()) {
            return ApiResponse::error('Item limit reached.', [], 403);
        }

        $validated = $request->validate([
            'name' => ['required', 'array'],
            'name.en' => ['required', 'string', 'min:2'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['nullable', 'array'],
            'price' => ['required', 'numeric', 'min:0'],
            'compare_price' => ['nullable', 'numeric', 'min:0'],
            'is_available' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'allergens' => ['nullable', 'array'],
            'calories' => ['nullable', 'integer'],
            'sort_order' => ['nullable', 'integer'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        $item = new MenuItem;
        $item->category_id = $validated['category_id'];
        $item->setTranslations('name', $validated['name']);
        if (! empty($validated['description'])) {
            $item->setTranslations('description', $validated['description']);
        }
        $item->fill(collect($validated)->except(['name', 'description', 'image'])->all());
        $item->save();

        if ($request->hasFile('image')) {
            $item->addMediaFromRequest('image')->toMediaCollection('images');
        }

        return ApiResponse::success(new MenuItemResource($item->load('media')), null, 201);
    }

    public function show(int $id): JsonResponse
    {
        return ApiResponse::success(
            new MenuItemResource(MenuItem::query()->with('media')->findOrFail($id))
        );
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $item = MenuItem::query()->findOrFail($id);

        $validated = $request->validate([
            'name' => ['sometimes', 'array'],
            'name.en' => ['sometimes', 'string', 'min:2'],
            'category_id' => ['sometimes', 'exists:categories,id'],
            'description' => ['nullable', 'array'],
            'price' => ['sometimes', 'numeric', 'min:0'],
            'compare_price' => ['nullable', 'numeric', 'min:0'],
            'is_available' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'allergens' => ['nullable', 'array'],
            'calories' => ['nullable', 'integer'],
            'sort_order' => ['nullable', 'integer'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        if (isset($validated['name'])) {
            $item->setTranslations('name', $validated['name']);
        }
        if (array_key_exists('description', $validated)) {
            $item->setTranslations('description', $validated['description'] ?? []);
        }
        $item->fill(collect($validated)->except(['name', 'description', 'image'])->all());
        $item->save();

        if ($request->hasFile('image')) {
            $item->addMediaFromRequest('image')->toMediaCollection('images');
        }

        return ApiResponse::success(new MenuItemResource($item->load('media')));
    }

    public function destroy(int $id): JsonResponse
    {
        MenuItem::query()->findOrFail($id)->delete();

        return ApiResponse::success(null, 'Item deleted');
    }

    public function toggle(int $id): JsonResponse
    {
        $item = MenuItem::query()->findOrFail($id);
        $item->update(['is_available' => ! $item->is_available]);

        return ApiResponse::success(new MenuItemResource($item->load('media')));
    }

    public function reorder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer'],
        ]);

        foreach ($validated['ids'] as $index => $itemId) {
            MenuItem::query()->where('id', $itemId)->update(['sort_order' => $index]);
        }

        return ApiResponse::success(null, 'Reordered');
    }

    public function addImage(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'max:5120'],
        ]);

        $item = MenuItem::query()->findOrFail($id);
        $media = $item->addMediaFromRequest('image')->toMediaCollection('images');

        return ApiResponse::success([
            'media_id' => $media->id,
            'url' => $media->getUrl('card'),
        ]);
    }

    public function removeImage(int $id, int $mediaId): JsonResponse
    {
        $item = MenuItem::query()->findOrFail($id);
        $item->media()->where('id', $mediaId)->firstOrFail()->delete();

        return ApiResponse::success(null, 'Image removed');
    }
}

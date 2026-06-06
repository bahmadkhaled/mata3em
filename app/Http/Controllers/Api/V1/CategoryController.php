<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Responses\ApiResponse;
use App\Models\Tenant\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Category::query()->orderBy('sort_order');

        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->integer('branch_id'));
        }

        return ApiResponse::success(CategoryResource::collection($query->get()));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'array'],
            'name.en' => ['required', 'string', 'min:2'],
            'branch_id' => ['required', 'exists:branches,id'],
            'description' => ['nullable', 'array'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        $category = new Category;
        $category->branch_id = $validated['branch_id'];
        $category->setTranslations('name', $validated['name']);
        if (! empty($validated['description'])) {
            $category->setTranslations('description', $validated['description']);
        }
        $category->sort_order = $validated['sort_order'] ?? 0;
        $category->is_active = $validated['is_active'] ?? true;
        $category->save();

        if ($request->hasFile('image')) {
            $category->addMediaFromRequest('image')->toMediaCollection('image');
        }

        return ApiResponse::success(new CategoryResource($category), null, 201);
    }

    public function show(int $id): JsonResponse
    {
        $category = Category::query()
            ->with([
                'menuItems' => fn ($q) => $q->orderBy('sort_order'),
                'menuItems.media',
            ])
            ->findOrFail($id);

        return ApiResponse::success(new CategoryResource($category));
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $category = Category::query()->findOrFail($id);

        $validated = $request->validate([
            'name' => ['sometimes', 'array'],
            'name.en' => ['sometimes', 'string', 'min:2'],
            'branch_id' => ['sometimes', 'exists:branches,id'],
            'description' => ['nullable', 'array'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        if (isset($validated['name'])) {
            $category->setTranslations('name', $validated['name']);
        }
        if (array_key_exists('description', $validated)) {
            $category->setTranslations('description', $validated['description'] ?? []);
        }
        $category->fill(collect($validated)->except(['name', 'description', 'image'])->all());
        $category->save();

        if ($request->hasFile('image')) {
            $category->clearMediaCollection('image');
            $category->addMediaFromRequest('image')->toMediaCollection('image');
        }

        return ApiResponse::success(new CategoryResource($category));
    }

    public function destroy(int $id): JsonResponse
    {
        Category::query()->findOrFail($id)->delete();

        return ApiResponse::success(null, 'Category deleted');
    }

    public function reorder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer'],
        ]);

        foreach ($validated['ids'] as $index => $categoryId) {
            Category::query()->where('id', $categoryId)->update(['sort_order' => $index]);
        }

        return ApiResponse::success(null, 'Reordered');
    }
}

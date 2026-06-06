<?php

namespace App\Livewire\Tenant;

use App\Models\Tenant\Branch;
use App\Models\Tenant\Category;
use App\Models\Tenant\MenuItem;
use App\Services\MenuCache;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.tenant', ['title' => 'Menu Builder'])]
class MenuBuilder extends Component
{
    use WithFileUploads;

    public $categories;

    public ?int $selectedCategory = null;

    public bool $showCategoryModal = false;

    public bool $showItemModal = false;

    public array $editingCategory = [
        'id' => null,
        'name' => ['en' => '', 'ar' => '', 'fr' => ''],
        'description' => ['en' => '', 'ar' => '', 'fr' => ''],
        'is_active' => true,
    ];

    public array $editingItem = [
        'id' => null,
        'category_id' => null,
        'name' => ['en' => '', 'ar' => '', 'fr' => ''],
        'description' => ['en' => '', 'ar' => '', 'fr' => ''],
        'price' => '',
        'compare_price' => '',
        'is_available' => true,
        'is_featured' => false,
        'calories' => null,
        'allergens' => [],
    ];

    public string $locale = 'en';

    public $categoryImage;

    public $itemImage;

    public array $allergenOptions = [
        'gluten' => 'Gluten',
        'dairy' => 'Dairy',
        'nuts' => 'Nuts',
        'eggs' => 'Eggs',
        'soy' => 'Soy',
        'halal' => 'Halal',
        'vegan' => 'Vegan',
    ];

    public function mount(): void
    {
        $this->loadCategories();
    }

    public function loadCategories(): void
    {
        $this->categories = Category::query()
            ->with(['menuItems' => fn ($q) => $q->orderBy('sort_order')])
            ->orderBy('sort_order')
            ->get();

        if ($this->selectedCategory === null && $this->categories->isNotEmpty()) {
            $this->selectedCategory = $this->categories->first()->id;
        }

        if ($this->selectedCategory && ! $this->categories->contains('id', $this->selectedCategory)) {
            $this->selectedCategory = $this->categories->first()?->id;
        }
    }

    public function selectCategory(int $categoryId): void
    {
        $this->selectedCategory = $categoryId;
    }

    public function openCategoryModal(?int $categoryId = null): void
    {
        $this->resetValidation();
        $this->locale = 'en';

        if ($categoryId) {
            $category = Category::query()->findOrFail($categoryId);
            $this->editingCategory = [
                'id' => $category->id,
                'name' => array_merge(['en' => '', 'ar' => '', 'fr' => ''], $category->getTranslations('name')),
                'description' => array_merge(['en' => '', 'ar' => '', 'fr' => ''], $category->getTranslations('description')),
                'is_active' => $category->is_active,
            ];
        } else {
            $this->editingCategory = [
                'id' => null,
                'name' => ['en' => '', 'ar' => '', 'fr' => ''],
                'description' => ['en' => '', 'ar' => '', 'fr' => ''],
                'is_active' => true,
            ];
        }

        $this->categoryImage = null;
        $this->showCategoryModal = true;
    }

    public function saveCategory(): void
    {
        $this->validate([
            'editingCategory.name.en' => ['required', 'string', 'max:255'],
            'editingCategory.name.ar' => ['nullable', 'string', 'max:255'],
            'editingCategory.name.fr' => ['nullable', 'string', 'max:255'],
            'categoryImage' => ['nullable', 'image', 'max:2048'],
        ]);

        $data = ['is_active' => $this->editingCategory['is_active']];

        if ($this->editingCategory['id']) {
            $category = Category::query()->findOrFail($this->editingCategory['id']);
            $category->update($data);
        } else {
            $branchId = Branch::query()->value('id');
            if (! $branchId) {
                $this->addError('editingCategory.name.en', 'Create a branch first.');

                return;
            }
            $maxOrder = Category::query()->where('branch_id', $branchId)->max('sort_order') ?? 0;
            $category = new Category([
                'branch_id' => $branchId,
                'sort_order' => $maxOrder + 1,
                ...$data,
            ]);
        }

        $category->setTranslations('name', $this->editingCategory['name']);
        $category->setTranslations('description', $this->editingCategory['description']);
        $category->save();

        if ($this->categoryImage) {
            $category->clearMediaCollection('image');
            $category->addMedia($this->categoryImage->getRealPath())
                ->usingFileName($this->categoryImage->getClientOriginalName())
                ->toMediaCollection('image');
        }

        $this->showCategoryModal = false;
        $this->categoryImage = null;
        $this->loadCategories();
        $this->selectedCategory = $category->id;
        MenuCache::forgetForBranch($category->branch_id);
        $this->dispatch('toast', message: 'Category saved.', type: 'success');
    }

    public function deleteCategory(int $categoryId): void
    {
        $branchId = Category::query()->whereKey($categoryId)->value('branch_id');
        Category::query()->whereKey($categoryId)->delete();
        if ($branchId) {
            MenuCache::forgetForBranch($branchId);
        }
        $this->loadCategories();
        $this->dispatch('toast', message: 'Category deleted.', type: 'success');
    }

    public function moveCategoryUp(int $categoryId): void
    {
        $category = Category::query()->findOrFail($categoryId);
        $previous = Category::query()
            ->where('branch_id', $category->branch_id)
            ->where('sort_order', '<', $category->sort_order)
            ->orderByDesc('sort_order')
            ->first();

        if ($previous) {
            [$category->sort_order, $previous->sort_order] = [$previous->sort_order, $category->sort_order];
            $category->save();
            $previous->save();
            $this->loadCategories();
        }
    }

    public function moveCategoryDown(int $categoryId): void
    {
        $category = Category::query()->findOrFail($categoryId);
        $next = Category::query()
            ->where('branch_id', $category->branch_id)
            ->where('sort_order', '>', $category->sort_order)
            ->orderBy('sort_order')
            ->first();

        if ($next) {
            [$category->sort_order, $next->sort_order] = [$next->sort_order, $category->sort_order];
            $category->save();
            $next->save();
            $this->loadCategories();
        }
    }

    public function openItemModal(?int $itemId = null): void
    {
        $this->resetValidation();
        $this->locale = 'en';

        if ($itemId) {
            $item = MenuItem::query()->findOrFail($itemId);
            $this->editingItem = [
                'id' => $item->id,
                'category_id' => $item->category_id,
                'name' => array_merge(['en' => '', 'ar' => '', 'fr' => ''], $item->getTranslations('name')),
                'description' => array_merge(['en' => '', 'ar' => '', 'fr' => ''], $item->getTranslations('description')),
                'price' => (string) $item->price,
                'compare_price' => $item->compare_price ? (string) $item->compare_price : '',
                'is_available' => $item->is_available,
                'is_featured' => $item->is_featured,
                'calories' => $item->calories,
                'allergens' => $item->allergens ?? [],
            ];
        } else {
            $this->editingItem = [
                'id' => null,
                'category_id' => $this->selectedCategory,
                'name' => ['en' => '', 'ar' => '', 'fr' => ''],
                'description' => ['en' => '', 'ar' => '', 'fr' => ''],
                'price' => '',
                'compare_price' => '',
                'is_available' => true,
                'is_featured' => false,
                'calories' => null,
                'allergens' => [],
            ];
        }

        $this->itemImage = null;
        $this->showItemModal = true;
    }

    public function saveItem(): void
    {
        $this->validate([
            'editingItem.category_id' => ['required', 'exists:categories,id'],
            'editingItem.name.en' => ['required', 'string', 'max:255'],
            'editingItem.price' => ['required', 'numeric', 'min:0'],
            'editingItem.compare_price' => ['nullable', 'numeric', 'min:0'],
            'editingItem.calories' => ['nullable', 'integer', 'min:0'],
            'itemImage' => ['nullable', 'image', 'max:2048'],
        ]);

        $data = [
            'category_id' => $this->editingItem['category_id'],
            'price' => $this->editingItem['price'],
            'compare_price' => $this->editingItem['compare_price'] ?: null,
            'is_available' => $this->editingItem['is_available'],
            'is_featured' => $this->editingItem['is_featured'],
            'calories' => $this->editingItem['calories'] ?: null,
            'allergens' => array_values($this->editingItem['allergens'] ?? []),
        ];

        if ($this->editingItem['id']) {
            $item = MenuItem::query()->findOrFail($this->editingItem['id']);
            $item->update($data);
        } else {
            if (! app(\App\Services\PlanLimits::class)->canAddItem()) {
                $this->dispatch('toast',
                    message: 'Item limit reached. Upgrade your plan.',
                    type: 'error'
                );
                auth()->user()?->notify(new \App\Notifications\PlanLimitReachedNotification('item'));

                return;
            }

            $maxOrder = MenuItem::query()
                ->where('category_id', $this->editingItem['category_id'])
                ->max('sort_order') ?? 0;
            $item = new MenuItem([
                ...$data,
                'sort_order' => $maxOrder + 1,
            ]);
        }

        $item->setTranslations('name', $this->editingItem['name']);
        $item->setTranslations('description', $this->editingItem['description']);
        $item->save();

        if ($this->itemImage) {
            $item->addMedia($this->itemImage->getRealPath())
                ->usingFileName($this->itemImage->getClientOriginalName())
                ->toMediaCollection('images');
        }

        $this->showItemModal = false;
        $this->itemImage = null;
        $branchId = $item->category?->branch_id;
        if ($branchId) {
            MenuCache::forgetForBranch($branchId);
        }
        $this->loadCategories();
        $this->dispatch('toast', message: 'Menu item saved.', type: 'success');
    }

    public function deleteItem(int $itemId): void
    {
        $branchId = MenuItem::query()->whereKey($itemId)->with('category')->first()?->category?->branch_id;
        MenuItem::query()->whereKey($itemId)->delete();
        if ($branchId) {
            MenuCache::forgetForBranch($branchId);
        }
        $this->loadCategories();
        $this->dispatch('toast', message: 'Menu item deleted.', type: 'success');
    }

    public function moveItemUp(int $itemId): void
    {
        $item = MenuItem::query()->findOrFail($itemId);
        $previous = MenuItem::query()
            ->where('category_id', $item->category_id)
            ->where('sort_order', '<', $item->sort_order)
            ->orderByDesc('sort_order')
            ->first();

        if ($previous) {
            [$item->sort_order, $previous->sort_order] = [$previous->sort_order, $item->sort_order];
            $item->save();
            $previous->save();
            $this->loadCategories();
        }
    }

    public function moveItemDown(int $itemId): void
    {
        $item = MenuItem::query()->findOrFail($itemId);
        $next = MenuItem::query()
            ->where('category_id', $item->category_id)
            ->where('sort_order', '>', $item->sort_order)
            ->orderBy('sort_order')
            ->first();

        if ($next) {
            [$item->sort_order, $next->sort_order] = [$next->sort_order, $item->sort_order];
            $item->save();
            $next->save();
            $this->loadCategories();
        }
    }

    public function render()
    {
        $selectedItems = $this->categories
            ->firstWhere('id', $this->selectedCategory)
            ?->menuItems ?? collect();

        return view('livewire.tenant.menu-builder', [
            'selectedItems' => $selectedItems,
            'branches' => Branch::query()->orderBy('id')->get(),
            'maxLangs' => app(\App\Services\PlanLimits::class)->getMaxLanguages(),
            'canExportPdf' => app(\App\Services\PlanLimits::class)->canExportPdf(),
        ]);
    }
}

<div>
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div class="flex gap-2">
            <button type="button" wire:click="openCategoryModal" class="rounded-lg bg-orange-500 px-4 py-2 text-sm font-medium text-white hover:bg-orange-600">
                + {{ __('tenant.menu.add_category') }}
            </button>
            <button type="button" wire:click="openItemModal" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-900 hover:bg-gray-50">
                + {{ __('tenant.menu.add_item') }}
            </button>
        </div>
        <div>
            @if ($canExportPdf)
                @if ($branches->count() > 1)
                    <div x-data="{ branchId: '{{ $branches->first()->id }}' }" class="flex items-center gap-2">
                        <select x-model="branchId" class="rounded-lg border border-gray-300 px-2 py-1.5 text-sm">
                            @foreach ($branches as $b)
                                <option value="{{ $b->id }}">{{ $b->getTranslation('name', 'en') }}</option>
                            @endforeach
                        </select>
                        <a :href="`{{ url('/menu/export-pdf') }}/${branchId}`" target="_blank" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium hover:bg-gray-50">
                            📄 {{ __('tenant.menu.export_pdf') }}
                        </a>
                    </div>
                @else
                    <a href="{{ route('tenant.menu.export-pdf') }}" target="_blank" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium hover:bg-gray-50">
                        📄 {{ __('tenant.menu.export_pdf') }}
                    </a>
                @endif
            @else
                <span class="cursor-not-allowed rounded-lg border border-gray-200 px-4 py-2 text-sm text-gray-400" title="{{ __('tenant.menu.export_pdf_locked') }}">
                    📄 {{ __('tenant.menu.export_pdf') }} 🔒
                </span>
            @endif
        </div>
    </div>

    <div class="flex flex-col gap-6 lg:flex-row">
        <aside class="w-full shrink-0 lg:w-72">
            <div class="rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-4 py-3">
                    <h2 class="text-sm font-semibold text-gray-900">Categories</h2>
                </div>
                <ul class="divide-y divide-gray-100">
                    @forelse ($categories as $category)
                        <li wire:key="cat-{{ $category->id }}">
                            <button
                                type="button"
                                wire:click="selectCategory({{ $category->id }})"
                                class="flex w-full items-center gap-2 px-4 py-3 text-start text-sm transition {{ $selectedCategory === $category->id ? 'bg-orange-50 text-orange-700' : 'hover:bg-gray-50' }}"
                            >
                                @if ($category->getFirstMediaUrl('image'))
                                    <img src="{{ $category->getFirstMediaUrl('image', 'thumb') ?: $category->getFirstMediaUrl('image') }}" alt="" class="h-8 w-8 rounded object-cover">
                                @else
                                    <span class="flex h-8 w-8 items-center justify-center rounded bg-gray-100 text-xs font-medium text-gray-500">
                                        {{ strtoupper(substr($category->getTranslation('name', 'en'), 0, 1)) }}
                                    </span>
                                @endif
                                <span class="min-w-0 flex-1 truncate font-medium">
                                    {{ $category->getTranslation('name', 'en') }}
                                </span>
                                <span class="text-xs text-gray-400">{{ $category->menuItems->count() }}</span>
                            </button>
                            <div class="flex items-center justify-end gap-1 border-t border-gray-50 px-2 py-1">
                                <button type="button" wire:click="moveCategoryUp({{ $category->id }})" class="rounded p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-700" title="Move up">↑</button>
                                <button type="button" wire:click="moveCategoryDown({{ $category->id }})" class="rounded p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-700" title="Move down">↓</button>
                                <button type="button" wire:click="openCategoryModal({{ $category->id }})" class="rounded p-1 text-xs text-orange-500 hover:bg-orange-50">Edit</button>
                                <button
                                    type="button"
                                    x-data
                                    @click="if (confirm('Delete this category and all its items?')) $wire.deleteCategory({{ $category->id }})"
                                    class="rounded p-1 text-xs text-red-600 hover:bg-red-50"
                                >Delete</button>
                            </div>
                        </li>
                    @empty
                        <li class="px-4 py-8 text-center text-sm text-gray-500">No categories yet.</li>
                    @endforelse
                </ul>
            </div>
        </aside>

        <section class="min-w-0 flex-1">
            @if ($selectedCategory)
                @php $active = $categories->firstWhere('id', $selectedCategory); @endphp
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900">
                        {{ $active?->getTranslation('name', 'en') ?? 'Items' }}
                    </h2>
                    <button type="button" wire:click="openItemModal" class="text-sm font-medium text-orange-500 hover:text-orange-600">+ Add item</button>
                </div>
                <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    @forelse ($selectedItems as $item)
                        <article wire:key="item-{{ $item->id }}" class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                            @if ($item->getFirstMediaUrl('images'))
                                <img src="{{ $item->getFirstMediaUrl('images') }}" alt="" class="h-36 w-full object-cover">
                            @else
                                <div class="flex h-36 items-center justify-center bg-gray-100 text-gray-400">
                                    <svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            @endif
                            <div class="p-4">
                                <div class="flex items-start justify-between gap-2">
                                    <h3 class="font-medium text-gray-900">{{ $item->getTranslation('name', 'en') }}</h3>
                                    @if ($item->is_featured)
                                        <span class="shrink-0 rounded-full bg-orange-100 px-2 py-0.5 text-xs text-orange-700">Featured</span>
                                    @endif
                                </div>
                                <p class="mt-1 text-lg font-semibold text-orange-500">${{ number_format($item->price, 2) }}</p>
                                @if ($item->compare_price)
                                    <p class="text-sm text-gray-400 line-through">${{ number_format($item->compare_price, 2) }}</p>
                                @endif
                                @if ($item->allergens)
                                    <div class="mt-2 flex flex-wrap gap-1">
                                        @foreach ($item->allergens as $allergen)
                                            <span class="rounded bg-gray-100 px-1.5 py-0.5 text-xs text-gray-600">{{ ucfirst($allergen) }}</span>
                                        @endforeach
                                    </div>
                                @endif
                                <div class="mt-3 flex flex-wrap items-center gap-2 border-t border-gray-100 pt-3">
                                    <span class="text-xs {{ $item->is_available ? 'text-green-600' : 'text-gray-400' }}">
                                        {{ $item->is_available ? 'Available' : 'Hidden' }}
                                    </span>
                                    <button type="button" wire:click="moveItemUp({{ $item->id }})" class="text-xs text-gray-400 hover:text-gray-700">↑</button>
                                    <button type="button" wire:click="moveItemDown({{ $item->id }})" class="text-xs text-gray-400 hover:text-gray-700">↓</button>
                                    <button type="button" wire:click="openItemModal({{ $item->id }})" class="text-xs text-orange-500">Edit</button>
                                    <button
                                        type="button"
                                        x-data
                                        @click="if (confirm('Delete this item?')) $wire.deleteItem({{ $item->id }})"
                                        class="text-xs text-red-600"
                                    >Delete</button>
                                </div>
                            </div>
                        </article>
                    @empty
                        <p class="col-span-full rounded-xl border border-dashed border-gray-200 bg-white py-12 text-center text-sm text-gray-500">
                            No items in this category.
                        </p>
                    @endforelse
                </div>
            @else
                <p class="rounded-xl border border-dashed border-gray-200 bg-white py-16 text-center text-sm text-gray-500">
                    Select or create a category to manage items.
                </p>
            @endif
        </section>
    </div>

    @if ($showCategoryModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" x-data x-trap.noscroll.inert>
            <div class="max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-xl bg-white p-6 shadow-xl">
                <h3 class="mb-4 text-lg font-semibold">{{ $editingCategory['id'] ? 'Edit' : 'New' }} Category</h3>
                <div class="mb-4 flex gap-2">
                    <button type="button" wire:click="$set('locale', 'en')" class="rounded-lg px-3 py-1 text-xs font-medium {{ $locale === 'en' ? 'bg-orange-500 text-white' : 'bg-gray-100 text-gray-700' }}">EN</button>
                    @if ($maxLangs >= 2)
                        <button type="button" wire:click="$set('locale', 'ar')" class="rounded-lg px-3 py-1 text-xs font-medium {{ $locale === 'ar' ? 'bg-orange-500 text-white' : 'bg-gray-100 text-gray-700' }}">AR</button>
                    @endif
                    @if ($maxLangs >= 3)
                        <button type="button" wire:click="$set('locale', 'fr')" class="rounded-lg px-3 py-1 text-xs font-medium {{ $locale === 'fr' ? 'bg-orange-500 text-white' : 'bg-gray-100 text-gray-700' }}">FR</button>
                    @endif
                </div>
                <div class="space-y-3">
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-600">Name</label>
                        <input wire:model="editingCategory.name.{{ $locale }}" type="text" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-orange-500 focus:ring-orange-500">
                        @error('editingCategory.name.en') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-600">Description</label>
                        <textarea wire:model="editingCategory.description.{{ $locale }}" rows="2" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-orange-500 focus:ring-orange-500"></textarea>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-600">Image</label>
                        <input type="file" wire:model="categoryImage" accept="image/*" class="w-full text-sm">
                        <div wire:loading wire:target="categoryImage" class="text-xs text-gray-500">Uploading…</div>
                    </div>
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" wire:model="editingCategory.is_active" class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                        Active
                    </label>
                </div>
                <div class="mt-6 flex justify-end gap-2">
                    <button type="button" wire:click="$set('showCategoryModal', false)" class="rounded-lg px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Cancel</button>
                    <button type="button" wire:click="saveCategory" wire:loading.attr="disabled" class="rounded-lg bg-orange-500 px-4 py-2 text-sm font-medium text-white hover:bg-orange-600">Save</button>
                </div>
            </div>
        </div>
    @endif

    @if ($showItemModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div class="max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-xl bg-white p-6 shadow-xl">
                <h3 class="mb-4 text-lg font-semibold">{{ $editingItem['id'] ? 'Edit' : 'New' }} Menu Item</h3>
                <div class="mb-4 flex gap-2">
                    <button type="button" wire:click="$set('locale', 'en')" class="rounded-lg px-3 py-1 text-xs font-medium {{ $locale === 'en' ? 'bg-orange-500 text-white' : 'bg-gray-100 text-gray-700' }}">EN</button>
                    @if ($maxLangs >= 2)
                        <button type="button" wire:click="$set('locale', 'ar')" class="rounded-lg px-3 py-1 text-xs font-medium {{ $locale === 'ar' ? 'bg-orange-500 text-white' : 'bg-gray-100 text-gray-700' }}">AR</button>
                    @endif
                    @if ($maxLangs >= 3)
                        <button type="button" wire:click="$set('locale', 'fr')" class="rounded-lg px-3 py-1 text-xs font-medium {{ $locale === 'fr' ? 'bg-orange-500 text-white' : 'bg-gray-100 text-gray-700' }}">FR</button>
                    @endif
                </div>
                <div class="space-y-3">
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-600">Category</label>
                        <select wire:model="editingItem.category_id" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->getTranslation('name', 'en') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-600">Name</label>
                        <input wire:model="editingItem.name.{{ $locale }}" type="text" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                        @error('editingItem.name.en') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-600">Description</label>
                        <textarea wire:model="editingItem.description.{{ $locale }}" rows="2" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="mb-1 block text-xs font-medium text-gray-600">Price</label>
                            <input wire:model="editingItem.price" type="number" step="0.01" min="0" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-gray-600">Compare price</label>
                            <input wire:model="editingItem.compare_price" type="number" step="0.01" min="0" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-600">Calories</label>
                        <input wire:model="editingItem.calories" type="number" min="0" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="mb-2 block text-xs font-medium text-gray-600">Allergens</label>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($allergenOptions as $key => $label)
                                <label class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 px-2 py-1 text-xs">
                                    <input type="checkbox" wire:model="editingItem.allergens" value="{{ $key }}" class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                                    {{ $label }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-600">Image</label>
                        <input type="file" wire:model="itemImage" accept="image/*" class="w-full text-sm">
                    </div>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" wire:model="editingItem.is_available" class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                            Available
                        </label>
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" wire:model="editingItem.is_featured" class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                            Show as Special
                        </label>
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-2">
                    <button type="button" wire:click="$set('showItemModal', false)" class="rounded-lg px-4 py-2 text-sm hover:bg-gray-100">Cancel</button>
                    <button type="button" wire:click="saveItem" class="rounded-lg bg-orange-500 px-4 py-2 text-sm font-medium text-white hover:bg-orange-600">Save</button>
                </div>
            </div>
        </div>
    @endif
</div>


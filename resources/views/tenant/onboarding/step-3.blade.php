@extends('layouts.onboarding', ['step' => 3])

@section('content')
<form method="POST" action="{{ route('tenant.onboarding.store', ['step' => 3]) }}" enctype="multipart/form-data" class="space-y-4">
    @csrf
    <h2 class="text-lg font-semibold">First menu item</h2>
    <p class="text-sm text-gray-500">Create a category and your first item.</p>
    <fieldset class="space-y-3 rounded-lg border border-gray-100 p-4">
        <legend class="text-sm font-medium">Category</legend>
        <div><label class="text-xs">Name (EN) *</label><input name="category_name_en" required class="mt-1 w-full rounded-lg border px-3 py-2 text-sm"></div>
        <div><label class="text-xs">Name (AR)</label><input name="category_name_ar" class="mt-1 w-full rounded-lg border px-3 py-2 text-sm"></div>
        <div><label class="text-xs">Image (optional)</label><input type="file" name="category_image" accept="image/*" class="mt-1 w-full text-sm"></div>
    </fieldset>
    <fieldset class="space-y-3 rounded-lg border border-gray-100 p-4">
        <legend class="text-sm font-medium">Menu item</legend>
        <div><label class="text-xs">Name (EN) *</label><input name="item_name_en" required class="mt-1 w-full rounded-lg border px-3 py-2 text-sm"></div>
        <div><label class="text-xs">Name (AR)</label><input name="item_name_ar" class="mt-1 w-full rounded-lg border px-3 py-2 text-sm"></div>
        <div><label class="text-xs">Price *</label><input name="price" type="number" step="0.01" min="0" required class="mt-1 w-full rounded-lg border px-3 py-2 text-sm"></div>
        <div><label class="text-xs">Description</label><textarea name="description_en" rows="2" class="mt-1 w-full rounded-lg border px-3 py-2 text-sm"></textarea></div>
        <div><label class="text-xs">Image (optional)</label><input type="file" name="item_image" accept="image/*" class="mt-1 w-full text-sm"></div>
    </fieldset>
    <button type="submit" class="w-full rounded-lg bg-orange-500 py-2.5 text-sm font-semibold text-white hover:bg-orange-600">Continue</button>
</form>
@endsection


@extends('layouts.onboarding', ['step' => 1])

@section('content')
<form method="POST" action="{{ route('tenant.onboarding.store', ['step' => 1]) }}" enctype="multipart/form-data" class="space-y-4" x-data="{ locale: 'en' }">
    @csrf
    <h2 class="text-lg font-semibold">Restaurant info</h2>
    <div class="flex gap-2 border-b border-gray-200">
        @foreach (['en' => 'EN', 'ar' => 'AR', 'fr' => 'FR'] as $code => $label)
            <button type="button" @click="locale = '{{ $code }}'" :class="locale === '{{ $code }}' ? 'border-orange-500 text-orange-600' : 'border-transparent'" class="border-b-2 px-3 py-1 text-sm">{{ $label }}</button>
        @endforeach
    </div>
    <div x-show="locale === 'en'"><label class="text-sm font-medium">Name (English) *</label><input name="name_en" value="{{ old('name_en', $tenant->name) }}" required class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"></div>
    <div x-show="locale === 'ar'" x-cloak><label class="text-sm font-medium">Name (Arabic)</label><input name="name_ar" value="{{ old('name_ar', data_get($tenant->data, 'name_translations.ar')) }}" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"></div>
    <div x-show="locale === 'fr'" x-cloak><label class="text-sm font-medium">Name (French)</label><input name="name_fr" value="{{ old('name_fr', data_get($tenant->data, 'name_translations.fr')) }}" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"></div>
    <div>
        <label class="text-sm font-medium">Default language</label>
        <div class="mt-2 flex gap-4 text-sm">
            @foreach (['en' => 'English', 'ar' => 'Arabic', 'fr' => 'French'] as $code => $label)
                <label class="flex items-center gap-2"><input type="radio" name="default_locale" value="{{ $code }}" @checked(old('default_locale', tenant('default_locale') ?? 'en') === $code)> {{ $label }}</label>
            @endforeach
        </div>
    </div>
    <div>
        <label class="text-sm font-medium">Logo</label>
        <input type="file" name="logo" accept="image/*" class="mt-1 w-full text-sm">
    </div>
    <div x-data="{ color: '{{ old('brand_color', tenant('brand_color') ?? '#f97316') }}' }">
        <label class="text-sm font-medium">Brand color</label>
        <div class="mt-2 flex gap-3">
            <input type="color" x-model="color" name="brand_color" class="h-10 w-14 rounded border">
            <input type="text" x-model="color" class="flex-1 rounded-lg border border-gray-300 px-3 py-2 font-mono text-sm">
        </div>
    </div>
    <button type="submit" class="w-full rounded-lg bg-orange-500 py-2.5 text-sm font-semibold text-white hover:bg-orange-600">Continue</button>
</form>
@endsection


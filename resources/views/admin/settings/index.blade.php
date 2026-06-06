@extends('layouts.admin')

@section('title', 'Platform Settings')

@section('content')
<div class="max-w-3xl space-y-6">

    {{-- Platform Branding --}}
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf

        {{-- Logo --}}
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm mb-6">
            <h2 class="text-base font-semibold text-slate-900 mb-1">Platform Logo</h2>
            <p class="text-sm text-slate-500 mb-5">This logo appears on the marketing homepage and admin panel. Recommended: PNG with transparent background, min 200 × 60 px.</p>

            <div class="flex items-start gap-6">
                {{-- Preview --}}
                <div class="w-32 h-20 rounded-xl border-2 border-dashed border-slate-200 flex items-center justify-center bg-slate-50 shrink-0 overflow-hidden" id="logo-preview-wrap">
                    @if($platformLogo)
                        <img src="{{ asset('storage/'.$platformLogo) }}" alt="Platform logo" class="max-h-full max-w-full object-contain" id="logo-preview">
                    @else
                        <span class="text-xs text-slate-400 text-center px-2" id="logo-placeholder">No logo uploaded</span>
                        <img src="" alt="" class="hidden max-h-full max-w-full object-contain" id="logo-preview">
                    @endif
                </div>

                <div class="flex-1">
                    <label class="block mb-2">
                        <span class="text-sm font-medium text-slate-700 block mb-1">Upload new logo</span>
                        <input type="file" name="platform_logo" accept="image/png,image/jpeg,image/svg+xml,image/webp"
                               class="block w-full text-sm text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 cursor-pointer"
                               onchange="previewLogo(this)">
                    </label>
                    <p class="text-xs text-slate-400">PNG, JPG, SVG or WebP · Max 2 MB</p>
                    @error('platform_logo') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- General Info --}}
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm mb-6">
            <h2 class="text-base font-semibold text-slate-900 mb-5">Platform Info</h2>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Platform name</label>
                    <input type="text" name="platform_name" value="{{ old('platform_name', $platformName) }}"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-100">
                    @error('platform_name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Contact email</label>
                    <input type="email" name="contact_email" value="{{ old('contact_email', $contactEmail) }}"
                           placeholder="hello@mata3em.com"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-100">
                    @error('contact_email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tagline</label>
                    <input type="text" name="platform_tagline" value="{{ old('platform_tagline', $platformTagline) }}"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-100">
                </div>
            </div>
        </div>

        {{-- Branding --}}
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm mb-6">
            <h2 class="text-base font-semibold text-slate-900 mb-1">Platform Branding</h2>
            <p class="text-sm text-slate-500 mb-5">Primary color used across the marketing site and email templates.</p>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Primary color</label>
                    <div class="flex items-center gap-3">
                        <input type="color" name="platform_color" id="platform_color"
                               value="{{ old('platform_color', $platformColor) }}"
                               class="h-10 w-14 cursor-pointer rounded-lg border border-slate-300"
                               oninput="document.getElementById('platform_color_hex').value = this.value">
                        <input type="text" id="platform_color_hex"
                               value="{{ old('platform_color', $platformColor) }}"
                               class="w-28 rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono"
                               oninput="document.getElementById('platform_color').value = this.value">
                    </div>
                    @error('platform_color') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Free trial days</label>
                    <input type="number" name="trial_days" value="{{ old('trial_days', $trialDays) }}"
                           min="0" max="365"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-100">
                </div>
            </div>
        </div>

        {{-- Save --}}
        <div class="flex justify-end gap-3">
            <button type="submit"
                    class="inline-flex items-center gap-2 rounded-lg bg-orange-500 px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-600 transition-colors">
                Save Settings
            </button>
        </div>
    </form>
</div>

<script>
function previewLogo(input) {
    const preview = document.getElementById('logo-preview');
    const placeholder = document.getElementById('logo-placeholder');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            if (placeholder) placeholder.classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection

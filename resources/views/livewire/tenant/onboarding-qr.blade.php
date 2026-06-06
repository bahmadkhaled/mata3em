<div class="mt-6 space-y-4">
    <div>
        <label class="text-sm font-medium">QR label</label>
        <input wire:model="label" type="text" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
        @error('label') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
    <button type="button" wire:click="generate" class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-800">Generate QR</button>

    @if ($generatedQr)
        <div class="flex flex-col items-center rounded-lg border border-gray-200 bg-gray-50 p-6">
            <div class="rounded-lg bg-white p-4">{!! $this->qrSvg() !!}</div>
            <p class="mt-4 break-all text-center text-xs text-gray-600">{{ $generatedQr->menuUrl() }}</p>
            <div class="mt-4 flex flex-wrap justify-center gap-2">
                <a href="{{ route('tenant.qr.download', $generatedQr) }}" class="rounded-lg border px-3 py-1.5 text-sm hover:bg-white">Download QR</a>
                <button type="button" x-data @click="navigator.clipboard.writeText(@js($generatedQr->menuUrl())); $dispatch('toast', { message: 'Link copied!', type: 'success' })" class="rounded-lg border px-3 py-1.5 text-sm hover:bg-white">Copy menu link</button>
                <a href="{{ $generatedQr->menuUrl() }}" target="_blank" class="rounded-lg bg-orange-500 px-3 py-1.5 text-sm text-white hover:bg-orange-600">Open my menu →</a>
            </div>
        </div>
    @endif
</div>


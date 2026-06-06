<div>
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <label class="mb-1 block text-xs font-medium text-gray-600">Branch</label>
            <select wire:model.live="branchId" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
                @foreach ($branches as $branch)
                    <option value="{{ $branch->id }}">{{ $branch->getTranslation('name', 'en') }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="mb-8 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
        <h2 class="mb-3 text-sm font-semibold text-gray-900">Generate QR code</h2>
        <form wire:submit="generate" class="flex flex-wrap items-end gap-3">
            <div class="min-w-[200px] flex-1">
                <label class="mb-1 block text-xs font-medium text-gray-600">Label</label>
                <input wire:model="label" type="text" placeholder="e.g. Table 5" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                @error('label') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="rounded-lg bg-orange-500 px-5 py-2 text-sm font-medium text-white hover:bg-orange-600" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="generate">Generate</span>
                <span wire:loading wire:target="generate">Generating…</span>
            </button>
        </form>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-start font-medium text-gray-600">Label</th>
                    <th class="px-4 py-3 text-start font-medium text-gray-600">Token</th>
                    <th class="px-4 py-3 text-center font-medium text-gray-600">Preview</th>
                    <th class="px-4 py-3 text-end font-medium text-gray-600">Scans</th>
                    <th class="px-4 py-3 text-end font-medium text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($qrCodes as $qr)
                    <tr wire:key="qr-{{ $qr->id }}">
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $qr->label }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2" x-data="{ copied: false }">
                                <code class="max-w-[140px] truncate rounded bg-gray-100 px-2 py-1 text-xs">{{ $qr->token }}</code>
                                <button
                                    type="button"
                                    @click="navigator.clipboard.writeText('{{ $qr->token }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                    class="text-xs text-orange-500 hover:text-orange-600"
                                    x-text="copied ? 'Copied!' : 'Copy'"
                                ></button>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="inline-block rounded border border-gray-100 bg-white p-1">
                                {!! $this->qrSvg($qr) !!}
                            </div>
                        </td>
                        <td class="px-4 py-3 text-end text-gray-700">{{ number_format($qr->scans_count) }}</td>
                        <td class="px-4 py-3 text-end">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('tenant.qr.download', $qr) }}" class="text-xs font-medium text-orange-500 hover:text-orange-600">Download</a>
                                <button
                                    type="button"
                                    x-data
                                    @click="if (confirm('Delete this QR code?')) $wire.deleteQr({{ $qr->id }})"
                                    class="text-xs text-red-600 hover:text-red-700"
                                >Delete</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-12 text-center text-gray-500">No QR codes for this branch yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>



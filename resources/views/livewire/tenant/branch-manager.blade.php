<div>
    <div class="mb-6 flex items-center justify-between">
        <p class="text-sm text-gray-500">Manage locations, hours, and contact details.</p>
        <button type="button" wire:click="openModal" class="rounded-lg bg-orange-500 px-4 py-2 text-sm font-medium text-white hover:bg-orange-600">+ Branch</button>
    </div>

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @foreach ($branches as $branch)
            <article wire:key="branch-{{ $branch->id }}" class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <h2 class="truncate font-semibold text-gray-900">{{ $branch->getTranslation('name', 'en') }}</h2>
                        @if ($branch->phone)
                            <p class="mt-1 text-sm text-gray-500">{{ $branch->phone }}</p>
                        @endif
                        @if ($branch->whatsapp_number)
                            <p class="text-sm text-green-600">WhatsApp: {{ $branch->whatsapp_number }}</p>
                        @endif
                    </div>
                    <button type="button" wire:click="toggleActive({{ $branch->id }})" class="shrink-0 rounded-full px-2 py-1 text-xs font-medium {{ $branch->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $branch->is_active ? 'Active' : 'Inactive' }}
                    </button>
                </div>
                @if ($branch->getTranslation('address', 'en'))
                    <p class="mt-2 line-clamp-2 text-sm text-gray-500">{{ $branch->getTranslation('address', 'en') }}</p>
                @endif
                @if ($branch->google_maps_url)
                    <a href="{{ $branch->google_maps_url }}" target="_blank" rel="noopener" class="mt-2 inline-block text-xs text-orange-500 hover:underline">View on Maps</a>
                @endif
                <button type="button" wire:click="openModal({{ $branch->id }})" class="mt-4 text-sm font-medium text-orange-500 hover:text-orange-600">Edit branch</button>
            </article>
        @endforeach
    </div>

    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" x-data x-trap.noscroll.inert>
            <div class="max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-xl bg-white p-6 shadow-xl">
                <h3 class="mb-4 text-lg font-semibold text-gray-900">{{ $editingId ? 'Edit' : 'New' }} Branch</h3>

                <div class="mb-4 flex gap-2">
                    <button type="button" wire:click="$set('localeTab', 'en')" class="rounded-lg px-3 py-1 text-xs font-medium {{ $localeTab === 'en' ? 'bg-orange-500 text-white' : 'bg-gray-100 text-gray-700' }}">EN</button>
                    @if ($maxLangs >= 2)
                        <button type="button" wire:click="$set('localeTab', 'ar')" class="rounded-lg px-3 py-1 text-xs font-medium {{ $localeTab === 'ar' ? 'bg-orange-500 text-white' : 'bg-gray-100 text-gray-700' }}">AR</button>
                    @endif
                    @if ($maxLangs >= 3)
                        <button type="button" wire:click="$set('localeTab', 'fr')" class="rounded-lg px-3 py-1 text-xs font-medium {{ $localeTab === 'fr' ? 'bg-orange-500 text-white' : 'bg-gray-100 text-gray-700' }}">FR</button>
                    @endif
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-600">Name</label>
                        <input wire:model="form.name.{{ $localeTab }}" type="text" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                        @error('form.name.en') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-600">Address</label>
                        <textarea wire:model="form.address.{{ $localeTab }}" rows="2" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"></textarea>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-medium text-gray-600">Phone</label>
                            <input wire:model="form.phone" type="text" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-gray-600">WhatsApp</label>
                            <input wire:model="form.whatsapp_number" type="text" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-600">Google Maps URL</label>
                        <input wire:model="form.google_maps_url" type="url" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-medium text-gray-600">Latitude</label>
                            <input wire:model="form.latitude" type="text" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-gray-600">Longitude</label>
                            <input wire:model="form.longitude" type="text" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                        </div>
                    </div>

                    <div>
                        <p class="mb-2 text-xs font-medium text-gray-600">Opening hours</p>
                        <div class="space-y-2">
                            @foreach ($days as $day)
                                <div class="flex flex-wrap items-center gap-2 rounded-lg border border-gray-100 bg-gray-50 px-3 py-2 text-sm" wire:key="day-{{ $day }}">
                                    <label class="flex w-28 items-center gap-2 capitalize">
                                        <input type="checkbox" wire:model.live="form.opening_hours.{{ $day }}.open" class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                                        {{ $day }}
                                    </label>
                                    <input type="time" wire:model="form.opening_hours.{{ $day }}.from" class="rounded border border-gray-300 px-2 py-1 text-xs" @disabled(!($form['opening_hours'][$day]['open'] ?? false))>
                                    <span class="text-gray-400">–</span>
                                    <input type="time" wire:model="form.opening_hours.{{ $day }}.to" class="rounded border border-gray-300 px-2 py-1 text-xs" @disabled(!($form['opening_hours'][$day]['open'] ?? false))>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" wire:model="form.is_active" class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                        Branch is active
                    </label>
                </div>

                <div class="mt-6 flex justify-end gap-2">
                    <button type="button" wire:click="$set('showModal', false)" class="rounded-lg px-4 py-2 text-sm hover:bg-gray-100">Cancel</button>
                    <button type="button" wire:click="save" class="rounded-lg bg-orange-500 px-4 py-2 text-sm font-medium text-white hover:bg-orange-600">Save</button>
                </div>
            </div>
        </div>
    @endif
</div>




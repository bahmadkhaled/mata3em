<div x-data="{ tab: 'general' }">
    <div class="mb-6 flex gap-2 border-b border-gray-200">
        @foreach ([
            'general' => 'General',
            'appearance' => 'Appearance',
            'billing' => 'Billing',
            'domain' => 'Custom Domain',
        ] as $key => $label)
            <button
                type="button"
                @click="tab = '{{ $key }}'"
                :class="tab === '{{ $key }}' ? 'border-orange-500 text-orange-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                class="border-b-2 px-4 py-2 text-sm font-medium transition"
            >
                {{ $label }}
            </button>
        @endforeach
    </div>

    <div x-show="tab === 'general'" x-cloak class="max-w-xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <form wire:submit="saveGeneral" class="space-y-4">
            <div>
                <label class="mb-1 block text-xs font-medium text-gray-600">Restaurant name</label>
                <input wire:model="name" type="text" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-gray-600">Phone</label>
                <input wire:model="phone" type="text" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-gray-600">WhatsApp</label>
                <input wire:model="whatsapp" type="text" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-gray-600">Default locale</label>
                @php $maxLangs = app(\App\Services\PlanLimits::class)->getMaxLanguages(); @endphp
                <select wire:model="default_locale" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                    <option value="en">English</option>
                    @if ($maxLangs >= 2)
                        <option value="ar">Arabic</option>
                    @endif
                    @if ($maxLangs >= 3)
                        <option value="fr">French</option>
                    @endif
                </select>
                @if ($maxLangs < 3)
                    <p class="mt-1 text-xs text-gray-500">Upgrade to Pro for more languages.</p>
                @endif
            </div>
            <button type="submit" class="rounded-lg bg-orange-500 px-4 py-2 text-sm font-medium text-white hover:bg-orange-600">Save general</button>
        </form>
    </div>

    <div x-show="tab === 'appearance'" x-cloak class="max-w-xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <form wire:submit="saveAppearance" class="space-y-4">
            <div>
                <label class="mb-1 block text-xs font-medium text-gray-600">Logo</label>
                @if ($tenant->logo)
                    <img src="{{ asset('storage/'.$tenant->logo) }}" alt="" class="mb-2 h-16 w-16 rounded-lg object-cover">
                @else
                    <p class="mb-2 text-xs text-gray-500">No logo yet. Upload an image below (stored on disk; tenant media library optional).</p>
                @endif
                <input type="file" wire:model="logo" accept="image/*" class="w-full text-sm">
                <div wire:loading wire:target="logo" class="text-xs text-gray-500">Uploading…</div>
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-gray-600">Brand color</label>
                <div class="flex items-center gap-3">
                    <input wire:model="brand_color" type="color" class="h-10 w-14 cursor-pointer rounded border border-gray-300">
                    <input wire:model="brand_color" type="text" class="flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm font-mono">
                </div>
                @error('brand_color') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            @if (app(\App\Services\PlanLimits::class)->planAllowsWhiteLabel())
                <div class="flex items-center justify-between rounded-lg border border-gray-200 p-4">
                    <div>
                        <p class="font-medium text-gray-900">White-label mode</p>
                        <p class="text-sm text-gray-500">Remove "Powered by MoviYum" from your menu</p>
                    </div>
                    <input type="checkbox" wire:model.live="whiteLabel" class="h-5 w-5 rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                </div>
            @endif
            <button type="submit" class="rounded-lg bg-orange-500 px-4 py-2 text-sm font-medium text-white hover:bg-orange-600">Save appearance</button>
        </form>
    </div>

    <div x-show="tab === 'billing'" x-cloak class="max-w-xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-gray-900">Current plan</h2>
        @if ($tenant->plan)
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between">
                    <dt class="text-gray-500">Plan</dt>
                    <dd class="font-medium text-gray-900">{{ $tenant->plan->name }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Monthly</dt>
                    <dd class="font-medium text-gray-900">${{ number_format($tenant->plan->price_monthly, 2) }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Max branches</dt>
                    <dd class="font-medium text-gray-900">{{ $tenant->plan->max_branches ?? 'Unlimited' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Max menu items</dt>
                    <dd class="font-medium text-gray-900">{{ $tenant->plan->max_items ?? 'Unlimited' }}</dd>
                </div>
            </dl>
            @if ($tenant->plan->features)
                <ul class="mt-4 list-inside list-disc text-sm text-gray-600">
                    @foreach ($tenant->plan->features as $feature)
                        <li>{{ $feature }}</li>
                    @endforeach
                </ul>
            @endif
        @else
            <p class="mt-4 text-sm text-gray-500">You are on a trial plan. Visit settings to upgrade when billing is enabled.</p>
        @endif
        <a href="{{ route('tenant.billing.index') }}" class="mt-6 inline-block text-sm font-medium text-orange-500 hover:text-orange-600">Manage subscription →</a>
    </div>

    <div x-show="tab === 'domain'" x-cloak class="max-w-2xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        @if (app(\App\Services\PlanLimits::class)->canUseCustomDomain())
            <p class="text-sm text-gray-600">Point a CNAME to <strong>{{ config('moviyum.tenants_cname_target') }}</strong></p>
            <form wire:submit="saveCustomDomain" class="mt-4 space-y-3">
                <input wire:model="custom_domain" type="text" placeholder="menu.myrestaurant.com" class="w-full rounded-lg border px-3 py-2 text-sm">
                <button type="submit" class="rounded-lg bg-orange-500 px-4 py-2 text-sm text-white">Save domain</button>
            </form>
            @if ($custom_domain && $verification_token)
                <p class="mt-4 rounded-lg bg-gray-50 p-3 text-xs">TXT _moviyum-verify.{{ $custom_domain }} = {{ $verification_token }}</p>
                <button type="button" wire:click="checkDomainVerification" class="mt-2 rounded-lg bg-gray-900 px-4 py-2 text-sm text-white">Verify domain</button>
            @endif
            @if (tenant('custom_domain_verified'))
                <p class="mt-4 text-sm font-medium text-green-700">✓ Active — {{ tenant('custom_domain') }}</p>
                <button type="button" wire:click="removeCustomDomain" class="mt-2 text-sm text-red-600">Remove</button>
            @endif
        @else
            <p class="text-sm text-gray-600">Upgrade to Pro for custom domains.</p>
            <a href="{{ route('tenant.billing.index') }}" class="mt-2 inline-block text-sm text-orange-500">Upgrade →</a>
        @endif
    </div>
</div>


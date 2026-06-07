<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register — Mata3em</title>
    @vite(['resources/css/app.css', 'resources/js/alpine.js'])
</head>
<body class="min-h-screen bg-gray-50 py-12">
    <div class="mx-auto max-w-lg px-4">
        <a href="{{ route('home') }}" class="mb-6 inline-block text-xl font-bold text-orange-500">Mata3em</a>

        <form method="POST" action="{{ route('register') }}"
              x-data="{
                  name: '{{ old('name') }}',
                  slug: '{{ old('slug') }}',
                  slugify(v) { return v.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, ''); },
                  updateSlug() { if (!this.slugManual) this.slug = this.slugify(this.name); },
                  slugManual: {{ old('slug') ? 'true' : 'false' }}
              }"
              class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            @csrf
            <h1 class="text-2xl font-bold text-gray-900">Create your restaurant</h1>
            <p class="mt-1 text-sm text-gray-500">14-day free trial included</p>

            @if ($errors->any())
                <div class="mt-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">
                    <ul class="list-disc ps-4">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            <div class="mt-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Restaurant name</label>
                    <input name="name" x-model="name" @input="updateSlug()" required
                           class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-orange-500 focus:ring-orange-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">URL slug</label>
                    <input name="slug" x-model="slug" @input="slugManual = true" required pattern="[a-z0-9]+(?:-[a-z0-9]+)*"
                           class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 font-mono text-sm">
                    <p class="mt-1 text-xs text-gray-500"><span x-text="slug || 'your-slug'"></span>.Mata3em.com</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Phone</label>
                    <input name="phone" value="{{ old('phone') }}" required class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">WhatsApp number</label>
                    <input name="whatsapp_number" value="{{ old('whatsapp_number') }}" placeholder="96170123456"
                           class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
                    <p class="mt-1 text-xs text-gray-500">For customer orders — international format, no + sign</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input name="email" type="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Password</label>
                        <input name="password" type="password" required class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Confirm</label>
                        <input name="password_confirmation" type="password" required class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
                    </div>
                </div>

                <fieldset>
                    <legend class="text-sm font-medium text-gray-700">Choose a plan</legend>
                    <div class="mt-2 space-y-2">
                        @foreach ($plans as $plan)
                            <label class="flex cursor-pointer items-start gap-3 rounded-lg border p-3 {{ (old('plan_id', $selectedPlan && $plans->firstWhere('slug', $selectedPlan)?->id) == $plan->id) ? 'border-orange-500 bg-orange-50' : 'border-gray-200' }}">
                                <input type="radio" name="plan_id" value="{{ $plan->id }}" class="mt-1"
                                       @checked(old('plan_id', $plans->firstWhere('slug', $selectedPlan)?->id) == $plan->id)>
                                <div>
                                    <span class="font-semibold">{{ $plan->name }}</span>
                                    <span class="text-gray-500"> — ${{ number_format($plan->price_monthly, 0) }}/mo</span>
                                    <p class="text-xs text-gray-500">{{ $plan->max_branches }} branches · {{ $plan->max_items }} items</p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <button type="submit" class="w-full rounded-lg bg-orange-500 py-3 font-semibold text-white hover:bg-orange-600">
                    Create my restaurant
                </button>
            </div>

            <p class="mt-4 text-center text-sm text-gray-500">
                Already have an account? <a href="{{ route('login') }}" class="text-orange-600 hover:underline">Sign in</a>
            </p>
        </form>
    </div>
</body>
</html>


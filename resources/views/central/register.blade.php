<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register — MoviYum</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-zinc-50 py-12">
    <form method="POST" action="{{ route('register') }}" class="mx-auto w-full max-w-lg rounded-xl border bg-white p-6 shadow-sm">
        @csrf
        <h1 class="mb-6 text-2xl font-bold">Start your restaurant</h1>
        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">
                <ul class="list-disc pl-4">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        <div class="space-y-4">
            <input name="name" value="{{ old('name') }}" required class="w-full rounded-lg border px-3 py-2" placeholder="Restaurant name">
            <input name="slug" value="{{ old('slug') }}" required pattern="[a-z0-9-]+" class="w-full rounded-lg border px-3 py-2" placeholder="Slug (e.g. mcdonalds)">
            <input name="phone" value="{{ old('phone') }}" required class="w-full rounded-lg border px-3 py-2" placeholder="Phone">
            <input name="email" type="email" value="{{ old('email') }}" required class="w-full rounded-lg border px-3 py-2" placeholder="Owner email">
            <input name="password" type="password" required class="w-full rounded-lg border px-3 py-2" placeholder="Password">
            <input name="password_confirmation" type="password" required class="w-full rounded-lg border px-3 py-2" placeholder="Confirm password">
            <select name="plan_id" required class="w-full rounded-lg border px-3 py-2">
                @foreach ($plans as $plan)
                    <option value="{{ $plan->id }}" @selected(old('plan_id') == $plan->id)>{{ $plan->name }} — ${{ $plan->price_monthly }}/mo</option>
                @endforeach
            </select>
            <button type="submit" class="w-full rounded-lg bg-orange-600 py-2 font-medium text-white">Create account</button>
        </div>
    </form>
</body>
</html>


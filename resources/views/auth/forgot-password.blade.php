<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot password — {{ tenant('name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-zinc-50 p-4">
    <div class="w-full max-w-md rounded-xl border bg-white p-6 shadow-sm">
        <h1 class="mb-2 text-xl font-bold text-gray-900">Forgot password?</h1>
        <p class="mb-6 text-sm text-gray-500">Enter your email and we will send you a reset link.</p>

        @if (session('status'))
            <div class="mb-4 rounded-lg bg-green-50 p-3 text-sm text-green-700">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ url('/forgot-password') }}" class="space-y-4" x-data="{ loading: false }" @submit="loading = true">
            @csrf
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:border-orange-500 focus:ring-orange-500"
                   placeholder="Email address">
            <button type="submit" :disabled="loading"
                    class="flex w-full items-center justify-center rounded-lg bg-orange-600 py-2.5 text-sm font-semibold text-white hover:bg-orange-700 disabled:opacity-60">
                <span x-show="!loading">Send reset link</span>
                <span x-show="loading" x-cloak>Sending…</span>
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-500">
            <a href="{{ url('/login') }}" class="font-medium text-orange-600 hover:text-orange-700">← Back to login</a>
        </p>
    </div>
</body>
</html>

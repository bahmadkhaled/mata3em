<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset password — {{ tenant('name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-zinc-50 p-4">
    <div class="w-full max-w-md rounded-xl border bg-white p-6 shadow-sm">
        <h1 class="mb-2 text-xl font-bold text-gray-900">Reset password</h1>
        <p class="mb-6 text-sm text-gray-500">Choose a new password for your account.</p>

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ url('/reset-password') }}" class="space-y-4" x-data="{ loading: false }" @submit="loading = true">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ $email }}">

            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700">Email</label>
                <input type="email" value="{{ $email }}" disabled
                       class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-600">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700">New password</label>
                <input type="password" name="password" required autofocus
                       class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:border-orange-500 focus:ring-orange-500">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700">Confirm password</label>
                <input type="password" name="password_confirmation" required
                       class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:border-orange-500 focus:ring-orange-500">
            </div>

            <button type="submit" :disabled="loading"
                    class="flex w-full items-center justify-center rounded-lg bg-orange-600 py-2.5 text-sm font-semibold text-white hover:bg-orange-700 disabled:opacity-60">
                <span x-show="!loading">Reset password</span>
                <span x-show="loading" x-cloak>Resetting…</span>
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-500">
            <a href="{{ url('/login') }}" class="font-medium text-orange-600 hover:text-orange-700">← Back to login</a>
        </p>
    </div>
</body>
</html>

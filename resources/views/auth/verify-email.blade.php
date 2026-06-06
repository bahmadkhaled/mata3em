<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verify email — {{ tenant('name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-zinc-50 p-4">
    <div class="w-full max-w-md rounded-xl border bg-white p-6 shadow-sm">
        <h1 class="mb-2 text-xl font-bold text-gray-900">Verify your email</h1>
        <p class="mb-6 text-sm text-gray-500">
            Thanks for signing up! Before continuing, please verify your email address by clicking the link we sent you.
        </p>

        @if (session('status'))
            <div class="mb-4 rounded-lg bg-green-50 p-3 text-sm text-green-700">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}" class="mb-4">
            @csrf
            <button type="submit" class="w-full rounded-lg bg-orange-600 py-2.5 text-sm font-semibold text-white hover:bg-orange-700">
                Resend verification email
            </button>
        </form>

        <form method="POST" action="{{ route('tenant.logout') }}" class="text-center">
            @csrf
            <button type="submit" class="text-sm font-medium text-gray-500 hover:text-gray-700">Log out</button>
        </form>
    </div>
</body>
</html>

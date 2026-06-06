<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login — {{ tenant('name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-zinc-50 p-4">
    <form method="POST" action="{{ url('/login') }}" class="w-full max-w-md rounded-xl border bg-white p-6 shadow-sm">
        @csrf
        <h1 class="mb-6 text-xl font-bold">{{ tenant('name') }}</h1>
        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</div>
        @endif
        <div class="space-y-4">
            <input type="email" name="email" value="{{ old('email', app()->isLocal() ? 'admin@moviyum.com' : '') }}" required class="w-full rounded-lg border px-3 py-2" placeholder="Email">
            <input type="password" name="password" @if(app()->isLocal()) value="password" @endif required class="w-full rounded-lg border px-3 py-2" placeholder="Password">
            <button type="submit" class="w-full rounded-lg bg-orange-600 py-2 text-white">Sign in</button>
            <p class="text-center text-sm">
                <a href="{{ url('/forgot-password') }}" class="text-gray-500 hover:text-orange-600">Forgot password?</a>
            </p>
        </div>
        @if (app()->isLocal())
            <p class="mt-4 text-center text-xs text-zinc-500">
                Local dev: <span class="font-mono">admin@moviyum.com</span> / <span class="font-mono">password</span>
            </p>
        @endif
    </form>
</body>
</html>


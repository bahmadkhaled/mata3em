<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in — MoviYum</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-gray-50 p-4">
    <div class="w-full max-w-md">
        <a href="{{ route('home') }}" class="mb-6 block text-center text-xl font-bold text-orange-500">MoviYum</a>
        <form method="POST" action="{{ route('login') }}" class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            @csrf
            <h1 class="text-xl font-bold text-gray-900">Sign in</h1>
            @if ($errors->any())
                <div class="mt-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</div>
            @endif
            <div class="mt-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input name="email" type="email" value="{{ old('email') }}" required autofocus
                           class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Password</label>
                    <input name="password" type="password" required class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
                </div>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="remember" class="rounded border-gray-300">
                    Remember me
                </label>
                <button type="submit" class="w-full rounded-lg bg-orange-500 py-2.5 font-semibold text-white hover:bg-orange-600">
                    Sign in
                </button>
            </div>
            <p class="mt-2 text-center text-sm"><a href="#" class="text-gray-500 hover:text-gray-700">Forgot password?</a></p>
            <p class="mt-4 text-center text-sm text-gray-500">
                New here? <a href="{{ route('register') }}" class="text-orange-600 hover:underline">Create your restaurant</a>
            </p>
        </form>
    </div>
</body>
</html>


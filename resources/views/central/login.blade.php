<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login — Mata3em</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-zinc-50 p-4">
    <form method="POST" action="{{ route('login') }}" class="w-full max-w-md rounded-xl border bg-white p-6 shadow-sm">
        @csrf
        <h1 class="mb-6 text-xl font-bold">Mata3em</h1>
        <div class="space-y-4">
            <input type="email" name="email" class="w-full rounded-lg border px-3 py-2" placeholder="Email">
            <input type="password" name="password" class="w-full rounded-lg border px-3 py-2" placeholder="Password">
            <button type="submit" class="w-full rounded-lg bg-orange-600 py-2 text-white">Sign in</button>
        </div>
        <p class="mt-4 text-center text-sm"><a href="{{ route('register') }}" class="text-orange-600">Register your restaurant</a></p>
    </form>
</body>
</html>


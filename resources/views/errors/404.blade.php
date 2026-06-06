<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Page not found — MoviYum</title>
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen flex-col items-center justify-center bg-gray-50 px-4 text-center">
    <p class="text-5xl font-bold text-orange-500">MoviYum</p>
    <h1 class="mt-6 text-2xl font-bold text-gray-900">Page not found</h1>
    <p class="mt-2 text-gray-600">The page you're looking for doesn't exist or was moved.</p>
    <a href="{{ url('/') }}" class="mt-8 rounded-lg bg-orange-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-orange-600">Go home</a>
</body>
</html>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Menu not available — Mata3em</title>
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen flex-col items-center justify-center bg-white px-4 text-center">
    @if (function_exists('tenant') && tenant('name'))
        <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-orange-500 text-2xl font-bold text-white">
            {{ strtoupper(substr(tenant('name'), 0, 1)) }}
        </div>
        <p class="text-sm text-gray-500">{{ tenant('name') }}</p>
    @else
        <p class="text-3xl font-bold text-orange-500">Mata3em</p>
    @endif
    <h1 class="mt-4 text-xl font-bold text-gray-900">This menu is not available</h1>
    <p class="mt-2 text-sm text-gray-600">The link may be invalid or the menu has been disabled.</p>
</body>
</html>


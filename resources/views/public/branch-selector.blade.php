<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ tenant('name') }} — Select branch</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-50 p-6">
    <div class="mx-auto max-w-md">
        <h1 class="text-xl font-bold text-gray-900">{{ tenant('name') }}</h1>
        <p class="mt-1 text-sm text-gray-500">Choose a location</p>
        <ul class="mt-6 space-y-2">
            @foreach ($branches as $branch)
                <li>
                    <a href="{{ url('/m/'.($branch->qrCodes()->latest()->value('token') ?? '')) }}" class="block rounded-lg border border-gray-200 bg-white px-4 py-3 hover:border-orange-500">
                        {{ $branch->getTranslation('name', app()->getLocale()) }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</body>
</html>


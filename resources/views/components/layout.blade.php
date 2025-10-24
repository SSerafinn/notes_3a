<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Notes App' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen text-gray-800">
    <nav class="bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-6xl mx-auto px-4 py-4">
            <h2 class="text-2xl font-semibold text-gray-900">
                Notes App
            </h2>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-8">
    {{ $slot }}
    </main>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Portal</title>

    {{-- Laravel Vite (Laravel 9+) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Tailwind CDN fallback (optional, remove in production) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@2.8.2/dist/alpine.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>
<body class="bg-gray-100 min-h-screen">

    {{-- Full-width responsive wrapper --}}
    {{-- <div class="w-full min-h-screen flex flex-col"> --}}
    <div id="search-container" class="w-full flex flex-col transition-all duration-300">
        @yield('content')
    </div>

    @stack('scripts')
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>

    {{-- Tailwind CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Flatpickr -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/style.css">
    {{-- Custom CSS & JS --}}
    <link rel="stylesheet" href="{{ asset('css/partials.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    <script src="{{ asset('js/partials.js') }}"></script>
    <script src="{{ asset('js/monitoring.js') }}"></script>
    {{-- Plugins --}}
    <link href="https://fonts.googleapis.com/css2?family=Nunito&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-white-50 text-gray-900">
    <div>
        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r fixed top-0 left-0 h-full">
            @include('partials.sidebar')
        </aside>

        <!-- Main Area -->
        <div class="ml-64 flex flex-col min-h-screen bg-gray"> 

            <!-- Navbar -->
            <header class="h-16 bg-white border-b shadow flex items-center px-4">
                @include('partials.navbar')
            </header>

            <!-- Content -->
            <main class="flex-1 p-6 bg-gray-30 overflow-y-auto">
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="bg-white border-t p-4 text-center text-sm text-gray-500">
                @include('partials.footer')
            </footer>
        </div>
    </div>
</body>
</html>

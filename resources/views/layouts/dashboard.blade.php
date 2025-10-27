<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard - Stockify')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        if (
            localStorage.getItem('color-theme') === 'dark' ||
            (!('color-theme' in localStorage) &&
                window.matchMedia('(prefers-color-scheme: dark)').matches)
        ) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="bg-gray-50 dark:bg-gray-900">
    {{-- 1. Navbar: Menggunakan Component --}}
    <x-navbar-dashboard />

    <div class="flex pt-16 overflow-hidden bg-gray-50 dark:bg-gray-900">
        {{-- 2. Sidebar: Menggunakan Component --}}
        <x-sidebar-dashboard />

        {{-- 3. Konten Utama: Area yang memuat produk --}}
        <div id="main-content" class="relative w-full h-full overflow-y-auto sm:ml-64">
            <main>
                @yield('content')
            </main>
        </div>
    </div>
        {{-- 4. Footer: Menggunakan Component --}}
            <x-footer-dashboard />
    
    <script src="https://unpkg.com/flowbite@1.5.3/dist/flowbite.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.2/datepicker.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    @stack('scripts')
</body>
</html>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PilahSampah') · PilahSampah</title>
    <meta name="description" content="@yield('meta_description', 'PilahSampah: Platform digital edukasi dan panduan pemilahan sampah rumah tangga di Indonesia.')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="flex min-h-screen flex-col bg-stone-50 text-slate-800">
    <x-navbar />

    <main class="flex-1">
        @yield('content')
    </main>

    <x-footer />

    <script>
        (function () {
            const toggle = document.getElementById('mobile-menu-toggle');
            const menu = document.getElementById('mobile-menu');
            if (!toggle || !menu) {
                return;
            }
            toggle.addEventListener('click', function () {
                const isHidden = menu.classList.toggle('hidden');
                toggle.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>

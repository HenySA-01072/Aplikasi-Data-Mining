<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}"> {{-- ✅ Ditambahkan --}}
    <title>@yield('title', 'Dashboard Layout')</title>

    {{-- CSS --}}
    <link href="{{ mix('css/app.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Sora:wght@300;400;600;700&display=swap" rel="stylesheet">

    {{-- Tailwind CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        .sidebar-item { transition: all 0.2s ease; }
        .sidebar-item.active { background: rgba(255,255,255,0.2); color: #fff; }
        .sidebar-item:not(.active):hover { background: rgba(255,255,255,0.1); }
    </style>

    @stack('styles')
</head>

<body class="h-full"
      style="background: #fdf4f8;">

    <div class="h-screen flex flex-col overflow-hidden">

        {{-- ── NAVBAR ── --}}
        <div class="shrink-0">
            @include('partials.navbar')
        </div>

        {{-- ── BARIS TENGAH ── --}}
        <div class="flex flex-1 overflow-hidden">

            @include('partials.sidebar')

            {{-- ── MAIN CONTENT ── --}}
            <main class="flex-1 overflow-y-auto p-6">

                <div class="text-xl font-bold mb-1" style="color:#4a0020;">
                    @yield('page-title', 'Dashboard')
                </div>
                <div class="text-sm mb-4" style="color:#9d1550;">
                    @yield('page-subtitle', 'Halaman ini masih kosong.')
                </div>

                @yield('content')

            </main>
        </div>
    </div>

    {{-- ── SCRIPTS ── --}}
    {{-- Lucide dimuat duluan agar tersedia saat @stack('scripts') dijalankan --}}
    <script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>

    {{-- ✅ @stack('scripts') dipindah ke sini, setelah lucide dimuat --}}
    @stack('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            lucide.createIcons();

            const toggleBtn = document.getElementById('sidebar-toggle');
            const sidebar   = document.getElementById('sidebar');
            const overlay   = document.getElementById('sidebar-overlay');

            if (toggleBtn && sidebar && overlay) {
                toggleBtn.addEventListener('click', () => {
                    sidebar.classList.toggle('-translate-x-full');
                    overlay.classList.toggle('hidden');
                });
                overlay.addEventListener('click', () => {
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.add('hidden');
                });
            }
        });
    </script>

</body>
</html>
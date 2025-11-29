<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Document Library'))</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-white min-h-screen flex flex-col">
    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-gradient-to-b from-gray-900 to-black text-gray-300 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                <div>
                    <h3 class="text-white font-bold text-lg mb-2">{{ config('app.name') }}</h3>
                    <p class="text-gray-400 text-sm">Sistem penilaian kinerja kepala sekolah yang terpercaya.</p>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Tautan Cepat</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Admin</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ url('/admin') }}" class="hover:text-white transition-colors">Panel Admin</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 pt-8">
                <p class="text-center text-gray-400 text-sm">
                    &copy; {{ date('Y') }} {{ config('app.name') }}. Semua hak dilindungi.
                </p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>

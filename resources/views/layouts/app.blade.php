<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - DONATECH</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800">

    {{-- Navbar --}}
    <nav class="bg-green-700 text-white">
        <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-3 px-4 py-3">
            <a href="{{ route('home') }}" class="text-lg font-bold">DONATECH</a>

            <div class="flex flex-wrap items-center gap-4 text-sm">
                <a href="{{ route('home') }}" class="hover:underline">Beranda</a>
                <a href="{{ route('programs.index') }}" class="hover:underline">Program</a>
                <a href="{{ route('transparency') }}" class="hover:underline">Transparansi</a>

                @auth
                    @if (auth()->user()->canAccessPanel())
                        <a href="{{ route('admin.dashboard') }}" class="hover:underline">Panel Admin</a>
                    @else
                        <a href="{{ route('account.donations') }}" class="hover:underline">Donasi Saya</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="hover:underline">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:underline">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded bg-white px-3 py-1 text-green-700">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-5xl px-4 py-6">
        @include('partials.flash')
        @yield('content')
    </main>

    <footer class="py-6 text-center text-xs text-gray-500">
        &copy; {{ date('Y') }} DONATECH - Sistem Informasi Pengelolaan Donasi
    </footer>
</body>
</html>

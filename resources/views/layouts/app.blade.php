<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - DONATECH</title>

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="public-page-bg text-gray-800">

    {{-- Navbar Fixed --}}
    <nav class="fixed top-0 left-0 right-0 z-[9999] bg-green-700 text-white shadow-md">

        <div class="flex w-full flex-wrap items-center justify-between gap-3 px-8 py-3">

            {{-- Logo DONATECH --}}
            <a href="{{ route('home') }}"
               class="flex items-center gap-3 text-lg font-bold">

                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#FAF5EF] text-[#873B2B]">
                    <i class="bi bi-heart-fill text-xl"></i>
                </span>

                <span>DONATECH</span>
            </a>

            {{-- Menu Navigasi --}}
            <div class="flex flex-wrap items-center gap-4 text-sm">

                <a href="{{ route('home') }}"
                   class="hover:underline">
                    Beranda
                </a>

                <a href="{{ route('programs.index') }}"
                   class="hover:underline">
                    Program
                </a>

                <a href="{{ route('transparency') }}"
                   class="hover:underline">
                    Transparansi
                </a>

                @auth

                    @if (auth()->user()->canAccessPanel())

                        <a href="{{ route('admin.dashboard') }}"
                           class="hover:underline">
                            Panel Admin
                        </a>

                    @else

                        <a href="{{ route('account.donations') }}"
                           class="hover:underline">
                            Donasi Saya
                        </a>

                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit" class="hover:underline">
                            Logout
                        </button>
                    </form>

                @else

                    <a href="{{ route('login') }}"
                       class="hover:underline">
                        Login Admin
                    </a>

                @endauth

            </div>
        </div>
    </nav>

    {{-- Ruang untuk Navbar Fixed --}}
    <div class="h-28 sm:h-20 md:h-14"></div>

    {{-- Konten Utama --}}
    <main class="mx-auto max-w-7xl px-6 pt-3 pb-6">
        @include('partials.flash')
        @yield('content')

    </main>

    {{-- Footer --}}
    <footer class="py-6 text-center text-xs text-gray-500">

        &copy; {{ date('Y') }} DONATECH - Sistem Informasi Pengelolaan Donasi

    </footer>

</body>
</html>
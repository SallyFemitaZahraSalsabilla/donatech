<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Admin DONATECH</title>

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Sidebar DONATECH */
        .admin-sidebar {
            background-color: #873B2B;
            color: #FAF5EF;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 24px 16px;
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            background-color: #FAF5EF;
            color: #873B2B;
            border-radius: 12px;
            font-size: 23px;
            flex-shrink: 0;
        }

        .sidebar-menu {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            margin: 3px 12px;
            border-radius: 8px;
            color: #FAF5EF;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .sidebar-menu i {
            width: 20px;
            font-size: 18px;
            text-align: center;
            flex-shrink: 0;
        }

        .sidebar-menu:hover,
        .sidebar-menu.active {
            background-color: #FAF5EF;
            color: #873B2B;
        }

        .sidebar-menu.active {
            font-weight: 600;
        }

        .sidebar-divider {
            border: 0;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            margin: 16px 20px;
        }

        .sidebar-logout {
            width: calc(100% - 24px);
            text-align: left;
            cursor: pointer;
        }

        .sidebar-logout:hover {
            background-color: #FBE2DC;
            color: #A52A2A;
        }
    </style>
</head>

<body class="bg-gray-100 text-gray-800">

@php($user = auth()->user())

<div class="flex min-h-screen">

    {{-- Sidebar --}}
    <aside class="admin-sidebar w-56 shrink-0">

        {{-- Logo dan Identitas --}}
        <div class="sidebar-brand">
            <div class="sidebar-logo">
                <i class="bi bi-heart-fill"></i>
            </div>

            <div>
                <p class="text-lg font-bold">DONATECH</p>
                <p class="text-xs text-[#E8C7B7]">
                    {{ $user->name }} ({{ $user->roleLabel() }})
                </p>
            </div>
        </div>

        <hr class="sidebar-divider">

        {{-- Menu Navigasi --}}
        <nav class="flex flex-col">

            {{-- Dashboard --}}
            <a href="{{ route('admin.dashboard') }}"
               class="sidebar-menu {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

                <i class="bi bi-grid-1x2"></i>
                <span>Dashboard</span>
            </a>

            @if ($user->isAdmin())

                {{-- Kategori --}}
                <a href="{{ route('admin.categories.index') }}"
                   class="sidebar-menu {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">

                    <i class="bi bi-tags"></i>
                    <span>Kategori</span>
                </a>

                {{-- Program Donasi --}}
                <a href="{{ route('admin.programs.index') }}"
                   class="sidebar-menu {{ request()->routeIs('admin.programs.*') ? 'active' : '' }}">

                    <i class="bi bi-heart"></i>
                    <span>Program Donasi</span>
                </a>

                {{-- Transaksi Donasi --}}
                <a href="{{ route('admin.donations.index') }}"
                   class="sidebar-menu {{ request()->routeIs('admin.donations.*') ? 'active' : '' }}">

                    <i class="bi bi-wallet2"></i>
                    <span>Transaksi Donasi</span>
                </a>

            @endif

            {{-- Penerima Bantuan --}}
            <a href="{{ route('admin.beneficiaries.index') }}"
               class="sidebar-menu {{ request()->routeIs('admin.beneficiaries.*') ? 'active' : '' }}">

                <i class="bi bi-people"></i>
                <span>Penerima Bantuan</span>
            </a>

            {{-- Penyaluran Bantuan --}}
            <a href="{{ route('admin.distributions.index') }}"
               class="sidebar-menu {{ request()->routeIs('admin.distributions.*') ? 'active' : '' }}">

                <i class="bi bi-box-seam"></i>
                <span>Penyaluran Bantuan</span>
            </a>

            <hr class="sidebar-divider">

            {{-- Lihat Website --}}
            <a href="{{ route('home') }}"
               class="sidebar-menu">

                <i class="bi bi-globe"></i>
                <span>Lihat Website</span>
            </a>

            {{-- Logout --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                        class="sidebar-menu sidebar-logout">

                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </button>
            </form>

        </nav>
    </aside>

    {{-- Konten --}}
    <main class="flex-1 p-6">

        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">

            <h1 class="text-xl font-bold">
                @yield('title')
            </h1>

            <div class="flex gap-2">
                @yield('actions')
            </div>

        </div>

        @include('partials.flash')
        @yield('content')

    </main>
</div>

</body>
</html>
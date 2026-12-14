<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Admin DONATECH</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800">
@php($user = auth()->user())

<div class="flex min-h-screen">
    {{-- Sidebar --}}
    <aside class="w-56 shrink-0 bg-green-800 text-white">
        <div class="p-4">
            <p class="text-lg font-bold">DONATECH</p>
            <p class="text-xs text-green-200">{{ $user->name }} ({{ $user->roleLabel() }})</p>
        </div>

        <nav class="flex flex-col text-sm">
            <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 hover:bg-green-700 {{ request()->routeIs('admin.dashboard') ? 'bg-green-900' : '' }}">Dashboard</a>

            @if ($user->isAdmin())
                <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 hover:bg-green-700 {{ request()->routeIs('admin.categories.*') ? 'bg-green-900' : '' }}">Kategori</a>
                <a href="{{ route('admin.programs.index') }}" class="px-4 py-2 hover:bg-green-700 {{ request()->routeIs('admin.programs.*') ? 'bg-green-900' : '' }}">Program Donasi</a>
                <a href="{{ route('admin.donations.index') }}" class="px-4 py-2 hover:bg-green-700 {{ request()->routeIs('admin.donations.*') ? 'bg-green-900' : '' }}">Transaksi Donasi</a>
            @endif

            <a href="{{ route('admin.beneficiaries.index') }}" class="px-4 py-2 hover:bg-green-700 {{ request()->routeIs('admin.beneficiaries.*') ? 'bg-green-900' : '' }}">Penerima Bantuan</a>
            <a href="{{ route('admin.distributions.index') }}" class="px-4 py-2 hover:bg-green-700 {{ request()->routeIs('admin.distributions.*') ? 'bg-green-900' : '' }}">Penyaluran Bantuan</a>

            <a href="{{ route('home') }}" class="mt-4 px-4 py-2 hover:bg-green-700">Lihat Website</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full px-4 py-2 text-left hover:bg-green-700">Logout</button>
            </form>
        </nav>
    </aside>

    {{-- Konten --}}
    <main class="flex-1 p-6">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-xl font-bold">@yield('title')</h1>
            <div class="flex gap-2">@yield('actions')</div>
        </div>

        @include('partials.flash')
        @yield('content')
    </main>
</div>
</body>
</html>

@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="card mb-6 p-6">
    <h1 class="text-2xl font-bold">Selamat datang di DONATECH</h1>
    <p class="mt-2 text-gray-600">Sistem informasi pengelolaan donasi dan penyaluran bantuan. Setiap dana masuk dan dana yang disalurkan dapat dilihat oleh publik.</p>
    <div class="mt-4 flex gap-2">
        <a href="{{ route('programs.index') }}" class="btn btn-primary">Mulai Berdonasi</a>
        <a href="{{ route('transparency') }}" class="btn btn-secondary">Lihat Laporan Dana</a>
    </div>
</div>

<div class="mb-6 grid gap-4 sm:grid-cols-4">
    <div class="card p-4"><p class="text-sm text-gray-500">Dana terkumpul</p><p class="text-lg font-bold">{{ rupiah($stats['collected']) }}</p></div>
    <div class="card p-4"><p class="text-sm text-gray-500">Dana tersalurkan</p><p class="text-lg font-bold">{{ rupiah($stats['distributed']) }}</p></div>
    <div class="card p-4"><p class="text-sm text-gray-500">Jumlah donatur</p><p class="text-lg font-bold">{{ $stats['donors'] }}</p></div>
    <div class="card p-4"><p class="text-sm text-gray-500">Jumlah program</p><p class="text-lg font-bold">{{ $stats['programs'] }}</p></div>
</div>

<h2 class="mb-3 text-lg font-bold">Program yang sedang berjalan</h2>
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($programs as $program)
        @include('partials.program-card', ['program' => $program])
    @empty
        <p class="text-gray-500">Belum ada program aktif.</p>
    @endforelse
</div>
@endsection

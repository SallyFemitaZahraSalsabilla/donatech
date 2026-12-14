@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan')

@section('content')
<section class="mx-auto max-w-lg px-4 py-24 text-center">
    <p class="text-6xl font-extrabold text-green-600">404</p>
    <h1 class="mt-4 text-2xl font-bold text-gray-800">Halaman tidak ditemukan</h1>
    <p class="mt-2 text-gray-500">Halaman yang Anda cari tidak tersedia atau sudah dipindahkan.</p>
    <a href="{{ route('home') }}" class="btn btn-primary mt-8">Ke Beranda</a>
</section>
@endsection

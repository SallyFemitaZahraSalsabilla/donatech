@extends('layouts.app')

@section('title', 'Akses Ditolak')

@section('content')
<section class="mx-auto max-w-lg px-4 py-24 text-center">
    <p class="text-6xl font-extrabold text-green-600">403</p>
    <h1 class="mt-4 text-2xl font-bold text-gray-800">Akses ditolak</h1>
    <p class="mt-2 text-gray-500">{{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses ke halaman ini.' }}</p>
    <a href="{{ auth()->check() ? auth()->user()->homeRoute() : route('home') }}" class="btn btn-primary mt-8">Kembali</a>
</section>
@endsection

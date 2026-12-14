@extends('layouts.app')

@section('title', 'Program Donasi')

@section('content')
<h1 class="mb-4 text-2xl font-bold">Program Donasi</h1>

<form method="GET" class="mb-6 flex flex-wrap gap-2">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari program..." class="form-input max-w-xs">
    <select name="kategori" class="form-input max-w-xs">
        <option value="">Semua kategori</option>
        @foreach ($categories as $category)
            <option value="{{ $category->slug }}" @selected(request('kategori') === $category->slug)>{{ $category->name }}</option>
        @endforeach
    </select>
    <button class="btn btn-primary">Cari</button>
</form>

<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($programs as $program)
        @include('partials.program-card', ['program' => $program])
    @empty
        <p class="text-gray-500">Program tidak ditemukan.</p>
    @endforelse
</div>

<div class="mt-6">{{ $programs->links() }}</div>
@endsection

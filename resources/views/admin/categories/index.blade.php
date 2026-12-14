@extends('layouts.admin')

{{-- [ANGGOTA 1] READ - Daftar Kategori --}}
@section('title', 'Kategori Program')

@section('actions')
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">+ Tambah Kategori</a>
@endsection

@section('content')
<div class="card overflow-x-auto p-4">
    <form method="GET" class="mb-4 flex gap-2">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama kategori..." class="form-input max-w-xs">
        <button class="btn btn-secondary">Cari</button>
    </form>

    <table class="table">
        <thead>
            <tr><th>No</th><th>Nama Kategori</th><th>Deskripsi</th><th>Jumlah Program</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>{{ $categories->firstItem() + $loop->index }}</td>
                    <td><span class="badge {{ $category->badgeClass() }}">{{ $category->name }}</span></td>
                    <td>{{ $category->description ?? '-' }}</td>
                    <td>{{ $category->programs_count }}</td>
                    <td class="whitespace-nowrap">
                        <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-secondary">Edit</a>
                        @include('partials.delete-button', ['action' => route('admin.categories.destroy', $category), 'name' => $category->name])
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-gray-500">Data tidak ditemukan.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">{{ $categories->links() }}</div>
</div>
@endsection

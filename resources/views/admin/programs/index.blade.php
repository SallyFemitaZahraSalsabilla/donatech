@extends('layouts.admin')

{{-- [ANGGOTA 1] READ - Daftar Program Donasi --}}
@section('title', 'Program Donasi')

@section('actions')
    <a href="{{ route('admin.programs.create') }}" class="btn btn-primary">+ Tambah Program</a>
@endsection

@section('content')
<div class="card overflow-x-auto p-4">
    <form method="GET" class="mb-4 flex gap-2">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama atau kode program..." class="form-input max-w-xs">
        <button class="btn btn-secondary">Cari</button>
    </form>

    <table class="table">
        <thead>
            <tr><th>Kode</th><th>Nama Program</th><th>Kategori</th><th>Target</th><th>Terkumpul</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($programs as $program)
                <tr>
                    <td>{{ $program->code }}</td>
                    <td>{{ $program->title }}</td>
                    <td>{{ $program->category->name }}</td>
                    <td>{{ rupiah($program->target_amount) }}</td>
                    <td>{{ rupiah($program->collected()) }} ({{ $program->progress() }}%)</td>
                    <td><span class="badge {{ $program->statusClass() }}">{{ $program->statusLabel() }}</span></td>
                    <td class="whitespace-nowrap">
                        <a href="{{ route('admin.programs.show', $program) }}" class="btn btn-sm btn-secondary">Detail</a>
                        <a href="{{ route('admin.programs.edit', $program) }}" class="btn btn-sm btn-secondary">Edit</a>
                        @include('partials.delete-button', ['action' => route('admin.programs.destroy', $program), 'name' => $program->title])
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-gray-500">Data tidak ditemukan.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">{{ $programs->links() }}</div>
</div>
@endsection

@extends('layouts.admin')

{{-- [ANGGOTA 4] READ - Daftar Penyaluran Bantuan --}}
@section('title', 'Penyaluran Bantuan')

@section('actions')
    <a href="{{ route('admin.distributions.create') }}" class="btn btn-primary">+ Tambah Penyaluran</a>
@endsection

@section('content')
<div class="card overflow-x-auto p-4">
    {{-- pencarian --}}
    <form method="GET" class="mb-4 flex gap-2">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari kode, penerima, atau keterangan..." class="form-input max-w-xs">
        <button class="btn btn-secondary">Cari</button>
    </form>

    {{-- tabel penyaluran --}}
    <table class="table">
        <thead>
            <tr><th>Kode</th><th>Tanggal</th><th>Program</th><th>Penerima</th><th>Nominal</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($distributions as $distribution)
                <tr>
                    <td>{{ $distribution->code }}</td>
                    <td>{{ $distribution->distributed_at->format('d/m/Y') }}</td>
                    <td>{{ $distribution->program->title }}</td>
                    <td>{{ $distribution->beneficiary->name }}</td>
                    <td>{{ rupiah($distribution->amount) }}</td>
                    <td><span class="badge {{ $distribution->statusClass() }}">{{ $distribution->statusLabel() }}</span></td>
                    <td class="whitespace-nowrap">
                        <a href="{{ route('admin.distributions.show', $distribution) }}" class="btn btn-sm btn-secondary">Detail</a>
                        <a href="{{ route('admin.distributions.edit', $distribution) }}" class="btn btn-sm btn-secondary">Edit</a>
                        @include('partials.delete-button', ['action' => route('admin.distributions.destroy', $distribution), 'name' => $distribution->code])
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-gray-500">Data penyaluran tidak ditemukan.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">{{ $distributions->links() }}</div>
</div>
@endsection

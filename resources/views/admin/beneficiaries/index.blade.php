@extends('layouts.admin')

{{-- [ANGGOTA 2] READ - Daftar Penerima Bantuan --}}
@section('title', 'Penerima Bantuan')

@section('actions')
    <a href="{{ route('admin.beneficiaries.create') }}" class="btn btn-primary">+ Tambah Penerima</a>
@endsection

@section('content')
<div class="card overflow-x-auto p-4">
    <form method="GET" class="mb-4 flex gap-2">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, kode, atau kota..." class="form-input max-w-xs">
        <button class="btn btn-secondary">Cari</button>
    </form>

    <table class="table">
        <thead>
            <tr><th>Kode</th><th>Nama Penerima</th><th>Jenis</th><th>Kota</th><th>Total Diterima</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($beneficiaries as $beneficiary)
                <tr>
                    <td>{{ $beneficiary->code }}</td>
                    <td>{{ $beneficiary->name }}</td>
                    <td>{{ $beneficiary->typeLabel() }}</td>
                    <td>{{ $beneficiary->city }}</td>
                    <td>{{ rupiah($beneficiary->received_amount ?? 0) }}</td>
                    <td>{{ $beneficiary->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                    <td class="whitespace-nowrap">
                        <a href="{{ route('admin.beneficiaries.show', $beneficiary) }}" class="btn btn-sm btn-secondary">Detail</a>
                        <a href="{{ route('admin.beneficiaries.edit', $beneficiary) }}" class="btn btn-sm btn-secondary">Edit</a>
                        @include('partials.delete-button', ['action' => route('admin.beneficiaries.destroy', $beneficiary), 'name' => $beneficiary->name])
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-gray-500">Data tidak ditemukan.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">{{ $beneficiaries->links() }}</div>
</div>
@endsection

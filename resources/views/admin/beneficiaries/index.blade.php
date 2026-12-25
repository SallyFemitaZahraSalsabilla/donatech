
@extends('layouts.admin')

{{-- [ANGGOTA 2] READ - Daftar Penerima Bantuan --}}
@section('title', 'Penerima Bantuan')

@section('actions')
    <a href="{{ route('admin.beneficiaries.create') }}" class="btn btn-primary">+ Tambah Penerima</a>
@endsection

@section('content')
<div class="card overflow-x-auto p-4">

    {{-- Search and Filter Beneficiaries --}}
    <form method="GET" class="mb-4 flex flex-wrap gap-2">

        <input
            type="search"
            name="q"
            value="{{ request('q') }}"
            placeholder="Cari nama, kode, atau kota..."
            class="form-input max-w-xs"
        >

        {{-- Filter by beneficiary type --}}
        <select name="type" class="form-input">
            <option value="">Semua Jenis</option>
            <option value="individu" @selected(request('type') === 'individu')>Individu</option>
            <option value="keluarga" @selected(request('type') === 'keluarga')>Keluarga</option>
            <option value="lembaga" @selected(request('type') === 'lembaga')>Lembaga / Yayasan</option>
            <option value="komunitas" @selected(request('type') === 'komunitas')>Komunitas / Kelompok</option>
        </select>

        {{-- Filter by beneficiary status --}}
        <select name="active" class="form-input">
            <option value="">Semua Status</option>
            <option value="1" @selected(request('active') === '1')>Aktif</option>
            <option value="0" @selected(request('active') === '0')>Nonaktif</option>
        </select>

        <button type="submit" class="btn btn-secondary">Cari / Filter</button>

        <a href="{{ route('admin.beneficiaries.index') }}" class="btn btn-secondary">
            Reset
        </a>
    </form>

    <table class="table">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Penerima</th>
                <th>Jenis</th>
                <th>Kota</th>
                <th>Total Diterima</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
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

                        @include('partials.delete-button', [
                            'action' => route('admin.beneficiaries.destroy', $beneficiary),
                            'name' => $beneficiary->name
                        ])
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-gray-500">
                        Data tidak ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Keep search and filter parameters when changing pages --}}
    <div class="mt-4">
        {{ $beneficiaries->links() }}
    </div>

</div>
@endsection

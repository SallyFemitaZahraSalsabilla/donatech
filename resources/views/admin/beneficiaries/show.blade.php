@extends('layouts.admin')

{{-- [ANGGOTA 2] READ - Detail Penerima Bantuan --}}
@section('title', 'Detail Penerima Bantuan')

@section('actions')
    <a href="{{ route('admin.beneficiaries.edit', $beneficiary) }}" class="btn btn-primary">Edit</a>
    <a href="{{ route('admin.beneficiaries.index') }}" class="btn btn-secondary">Kembali</a>
@endsection

@section('content')
<div class="card mb-6 max-w-2xl p-4">
    <table class="table">
        <tr><td class="w-48 text-gray-500">Kode</td><td>{{ $beneficiary->code }}</td></tr>
        <tr><td class="text-gray-500">Nama</td><td>{{ $beneficiary->name }}</td></tr>
        <tr><td class="text-gray-500">Jenis</td><td>{{ $beneficiary->typeLabel() }}</td></tr>
        <tr><td class="text-gray-500">Kontak</td><td>{{ $beneficiary->contact_person ?? '-' }}</td></tr>
        <tr><td class="text-gray-500">No. HP</td><td>{{ $beneficiary->phone ?? '-' }}</td></tr>
        <tr><td class="text-gray-500">Alamat</td><td>{{ $beneficiary->address }}, {{ $beneficiary->city }}</td></tr>
        <tr><td class="text-gray-500">Status</td><td>{{ $beneficiary->is_active ? 'Aktif' : 'Nonaktif' }}</td></tr>
        <tr><td class="text-gray-500">Catatan</td><td>{{ $beneficiary->notes ?? '-' }}</td></tr>
    </table>
</div>

<div class="card overflow-x-auto p-4">
    <h2 class="mb-3 font-bold">Riwayat Bantuan Diterima</h2>
    <table class="table">
        <thead><tr><th>Kode</th><th>Program</th><th>Nominal</th><th>Status</th><th>Tanggal</th></tr></thead>
        <tbody>
            @forelse ($distributions as $distribution)
                <tr>
                    <td>{{ $distribution->code }}</td>
                    <td>{{ $distribution->program->title }}</td>
                    <td>{{ rupiah($distribution->amount) }}</td>
                    <td><span class="badge {{ $distribution->statusClass() }}">{{ $distribution->statusLabel() }}</span></td>
                    <td>{{ $distribution->distributed_at->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-gray-500">Belum pernah menerima bantuan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

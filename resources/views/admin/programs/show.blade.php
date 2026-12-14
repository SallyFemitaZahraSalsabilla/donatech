@extends('layouts.admin')

{{-- [ANGGOTA 1] READ - Detail Program Donasi --}}
@section('title', 'Detail Program')

@section('actions')
    <a href="{{ route('admin.programs.edit', $program) }}" class="btn btn-primary">Edit</a>
    <a href="{{ route('admin.programs.index') }}" class="btn btn-secondary">Kembali</a>
@endsection

@section('content')
<div class="card mb-6 max-w-3xl p-4">
    <table class="table">
        <tr><td class="w-48 text-gray-500">Kode</td><td>{{ $program->code }}</td></tr>
        <tr><td class="text-gray-500">Nama program</td><td>{{ $program->title }}</td></tr>
        <tr><td class="text-gray-500">Kategori</td><td>{{ $program->category->name }}</td></tr>
        <tr><td class="text-gray-500">Status</td><td><span class="badge {{ $program->statusClass() }}">{{ $program->statusLabel() }}</span></td></tr>
        <tr><td class="text-gray-500">Ringkasan</td><td>{{ $program->summary }}</td></tr>
        <tr><td class="text-gray-500">Deskripsi</td><td class="whitespace-pre-line">{{ $program->description }}</td></tr>
        <tr><td class="text-gray-500">Periode</td><td>{{ $program->start_date->format('d/m/Y') }} s/d {{ $program->end_date?->format('d/m/Y') ?? '-' }}</td></tr>
        <tr><td class="text-gray-500">Target</td><td>{{ rupiah($program->target_amount) }}</td></tr>
        <tr><td class="text-gray-500">Terkumpul</td><td>{{ rupiah($program->collected()) }} ({{ $program->progress() }}%)</td></tr>
        <tr><td class="text-gray-500">Tersalurkan</td><td>{{ rupiah($program->distributed()) }}</td></tr>
        <tr><td class="text-gray-500">Sisa dana</td><td>{{ rupiah($program->balance()) }}</td></tr>
    </table>
</div>

<div class="card mb-6 overflow-x-auto p-4">
    <h2 class="mb-3 font-bold">10 Donasi Terakhir</h2>
    <table class="table">
        <thead><tr><th>Order ID</th><th>Donatur</th><th>Nominal</th><th>Status</th><th>Tanggal</th></tr></thead>
        <tbody>
            @forelse ($donations as $donation)
                <tr>
                    <td>{{ $donation->order_id }}</td>
                    <td>{{ $donation->donor_name }}</td>
                    <td>{{ rupiah($donation->amount) }}</td>
                    <td><span class="badge {{ $donation->statusClass() }}">{{ $donation->statusLabel() }}</span></td>
                    <td>{{ $donation->created_at->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-gray-500">Belum ada donasi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="card overflow-x-auto p-4">
    <h2 class="mb-3 font-bold">Riwayat Penyaluran</h2>
    <table class="table">
        <thead><tr><th>Kode</th><th>Penerima</th><th>Nominal</th><th>Status</th><th>Tanggal</th></tr></thead>
        <tbody>
            @forelse ($distributions as $distribution)
                <tr>
                    <td>{{ $distribution->code }}</td>
                    <td>{{ $distribution->beneficiary->name }}</td>
                    <td>{{ rupiah($distribution->amount) }}</td>
                    <td><span class="badge {{ $distribution->statusClass() }}">{{ $distribution->statusLabel() }}</span></td>
                    <td>{{ $distribution->distributed_at->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-gray-500">Belum ada penyaluran.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

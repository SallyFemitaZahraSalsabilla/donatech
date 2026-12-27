@extends('layouts.app')

{{-- [ANGGOTA 4] Halaman Transparansi Dana (publik) --}}
@section('title', 'Transparansi Dana')

@section('content')
<h1 class="mb-4 text-2xl font-bold">Laporan Transparansi Dana</h1>

{{-- ringkasan dana --}}
<div class="mb-6 grid gap-4 sm:grid-cols-3">
    <div class="card p-4"><p class="text-sm text-gray-500">Total dana masuk</p><p class="text-lg font-bold">{{ rupiah($totals['collected']) }}</p></div>
    <div class="card p-4"><p class="text-sm text-gray-500">Total dana tersalur</p><p class="text-lg font-bold">{{ rupiah($totals['distributed']) }}</p></div>
    <div class="card p-4"><p class="text-sm text-gray-500">Sisa dana</p><p class="text-lg font-bold">{{ rupiah($totals['balance']) }}</p></div>
</div>

{{-- rincian per program --}}
<div class="card mb-6 overflow-x-auto p-4">
    <h2 class="mb-3 font-bold">Rincian per Program</h2>
    <table class="table">
        <thead>
            <tr><th>Program</th><th>Status</th><th>Target</th><th>Dana Masuk</th><th>Tersalur</th><th>Sisa</th></tr>
        </thead>
        <tbody>
            @forelse ($programs as $program)
                <tr>
                    <td>{{ $program->title }}</td>
                    <td>{{ $program->statusLabel() }}</td>
                    <td>{{ rupiah($program->target_amount) }}</td>
                    <td>{{ rupiah($program->collected()) }}</td>
                    <td>{{ rupiah($program->distributed()) }}</td>
                    <td>{{ rupiah($program->balance()) }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-gray-500">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- penyaluran terbaru --}}
<div class="card overflow-x-auto p-4">
    <h2 class="mb-3 font-bold">Penyaluran Terbaru</h2>
    <table class="table">
        <thead><tr><th>Tanggal</th><th>Program</th><th>Penerima</th><th>Keterangan</th><th>Nominal</th><th>Status</th></tr></thead>
        <tbody>
            @forelse ($distributions as $distribution)
                <tr>
                    <td>{{ $distribution->distributed_at->format('d/m/Y') }}</td>
                    <td>{{ $distribution->program->title }}</td>
                    <td>{{ $distribution->beneficiary->name }}</td>
                    <td class="text-gray-500">{{ $distribution->description }}</td>
                    <td>{{ rupiah($distribution->amount) }}</td>
                    <td>{{ $distribution->statusLabel() }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-gray-500">Belum ada penyaluran.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

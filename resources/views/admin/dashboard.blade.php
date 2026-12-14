@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="mb-6 grid gap-4 sm:grid-cols-3">
    <div class="card p-4"><p class="text-sm text-gray-500">Total dana masuk</p><p class="text-lg font-bold">{{ rupiah($stats['total_in']) }}</p></div>
    <div class="card p-4"><p class="text-sm text-gray-500">Total dana tersalur</p><p class="text-lg font-bold">{{ rupiah($stats['total_out']) }}</p></div>
    <div class="card p-4"><p class="text-sm text-gray-500">Sisa dana</p><p class="text-lg font-bold">{{ rupiah($stats['balance']) }}</p></div>
    <div class="card p-4"><p class="text-sm text-gray-500">Program aktif</p><p class="text-lg font-bold">{{ $stats['active_programs'] }}</p></div>
    <div class="card p-4"><p class="text-sm text-gray-500">Donasi menunggu konfirmasi</p><p class="text-lg font-bold">{{ $stats['pending'] }}</p></div>
    <div class="card p-4"><p class="text-sm text-gray-500">Penerima bantuan aktif</p><p class="text-lg font-bold">{{ $stats['beneficiaries'] }}</p></div>
</div>

<div class="card overflow-x-auto p-4">
    <h2 class="mb-3 font-bold">10 Donasi Terbaru</h2>
    <table class="table">
        <thead><tr><th>Order ID</th><th>Donatur</th><th>Program</th><th>Nominal</th><th>Status</th><th>Tanggal</th></tr></thead>
        <tbody>
            @forelse ($recentDonations as $donation)
                <tr>
                    <td>{{ $donation->order_id }}</td>
                    <td>{{ $donation->donor_name }}</td>
                    <td>{{ $donation->program->title }}</td>
                    <td>{{ rupiah($donation->amount) }}</td>
                    <td><span class="badge {{ $donation->statusClass() }}">{{ $donation->statusLabel() }}</span></td>
                    <td>{{ $donation->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-gray-500">Belum ada donasi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

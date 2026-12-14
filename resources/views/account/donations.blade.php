@extends('layouts.app')

@section('title', 'Donasi Saya')

@section('content')
<h1 class="mb-1 text-2xl font-bold">Donasi Saya</h1>
<p class="mb-4 text-gray-600">Total donasi berhasil: <strong>{{ rupiah($summary['total']) }}</strong> ({{ $summary['count'] }} transaksi)</p>

<div class="card overflow-x-auto p-4">
    <form method="GET" class="mb-4 flex gap-2">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari order ID atau program..." class="form-input max-w-xs">
        <button class="btn btn-secondary">Cari</button>
    </form>

    <table class="table">
        <thead><tr><th>Order ID</th><th>Program</th><th>Nominal</th><th>Status</th><th>Tanggal</th><th></th></tr></thead>
        <tbody>
            @forelse ($donations as $donation)
                <tr>
                    <td>{{ $donation->order_id }}</td>
                    <td>{{ $donation->program->title }}</td>
                    <td>{{ rupiah($donation->amount) }}</td>
                    <td><span class="badge {{ $donation->statusClass() }}">{{ $donation->statusLabel() }}</span></td>
                    <td>{{ $donation->created_at->format('d/m/Y') }}</td>
                    <td><a href="{{ route('donations.show', $donation->order_id) }}" class="btn btn-sm btn-secondary">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-gray-500">Belum ada donasi.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">{{ $donations->links() }}</div>
</div>
@endsection

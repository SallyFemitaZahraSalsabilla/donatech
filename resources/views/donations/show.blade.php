@extends('layouts.app')

@section('title', 'Donasi '.$donation->order_id)

@section('content')
<div class="card mx-auto max-w-lg p-6">
    @if ($donation->isPaid())
        <h1 class="text-xl font-bold text-green-700">Terima kasih, donasi Anda berhasil!</h1>
    @elseif ($donation->status === 'pending')
        <h1 class="text-xl font-bold">Donasi tercatat, silakan transfer</h1>
        <p class="mt-1 text-sm text-gray-600">Admin akan mengubah status menjadi "Berhasil" setelah dana diterima.</p>
    @else
        <h1 class="text-xl font-bold text-red-700">Donasi gagal</h1>
    @endif

    <table class="table mt-4">
        <tr><td class="text-gray-500">Order ID</td><td>{{ $donation->order_id }}</td></tr>
        <tr><td class="text-gray-500">Program</td><td>{{ $donation->program->title }}</td></tr>
        <tr><td class="text-gray-500">Nominal</td><td class="font-bold">{{ rupiah($donation->amount) }}</td></tr>
        <tr><td class="text-gray-500">Status</td><td><span class="badge {{ $donation->statusClass() }}">{{ $donation->statusLabel() }}</span></td></tr>
    </table>

    @if ($donation->status === 'pending')
        <div class="mt-4 rounded bg-gray-50 p-3 text-sm">
            <p class="font-semibold">Rekening tujuan (contoh)</p>
            <p>Bank BSI - 7123456789 a.n. Yayasan DONATECH</p>
            <p class="text-gray-500">Tulis Order ID pada berita transfer.</p>
        </div>
    @endif

    <a href="{{ route('programs.show', $donation->program->slug) }}" class="btn btn-primary mt-4">Kembali ke program</a>
</div>
@endsection

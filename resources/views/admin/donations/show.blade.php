@extends('layouts.admin')

{{-- [ANGGOTA 3] READ - Detail Transaksi Donasi --}}
@section('title', 'Detail Transaksi '.$donation->order_id)

{{-- Tombol di bagian atas halaman: Edit dan Kembali --}}
@section('actions')
    <a href="{{ route('admin.donations.edit', $donation) }}" class="btn btn-primary">Edit</a>
    <a href="{{ route('admin.donations.index') }}" class="btn btn-secondary">Kembali</a>
@endsection

@section('content')
{{-- Tabel detail: satu baris untuk setiap informasi transaksi --}}
<div class="card max-w-2xl p-4">
    <table class="table">
        <tr><td class="w-48 text-gray-500">Order ID</td><td>{{ $donation->order_id }}</td></tr>
        <tr><td class="text-gray-500">Program</td><td>{{ $donation->program->title }}</td></tr>
        <tr><td class="text-gray-500">Nama donatur</td><td>{{ $donation->donor_name }} {{ $donation->is_anonymous ? '(anonim)' : '' }}</td></tr>
        <tr><td class="text-gray-500">Email</td><td>{{ $donation->donor_email }}</td></tr>
        {{-- Akun terisi jika donatur login saat berdonasi; jika tidak, dianggap tamu --}}
        <tr><td class="text-gray-500">Akun</td><td>{{ $donation->user?->name ?? 'Tamu (tanpa akun)' }}</td></tr>
        <tr><td class="text-gray-500">Nominal</td><td class="font-bold">{{ rupiah($donation->amount) }}</td></tr>
        <tr><td class="text-gray-500">Metode</td><td>{{ $donation->methodLabel() }}</td></tr>
        <tr><td class="text-gray-500">Status</td><td><span class="badge {{ $donation->statusClass() }}">{{ $donation->statusLabel() }}</span></td></tr>
        <tr><td class="text-gray-500">Tanggal dibuat</td><td>{{ $donation->created_at->format('d/m/Y H:i') }}</td></tr>
        {{-- Tanggal dibayar terisi otomatis saat status menjadi Berhasil --}}
        <tr><td class="text-gray-500">Tanggal dibayar</td><td>{{ $donation->paid_at?->format('d/m/Y H:i') ?? '-' }}</td></tr>
        <tr><td class="text-gray-500">Pesan</td><td>{{ $donation->message ?? '-' }}</td></tr>
        <tr><td class="text-gray-500">Catatan admin</td><td>{{ $donation->admin_note ?? '-' }}</td></tr>
    </table>
</div>
@endsection

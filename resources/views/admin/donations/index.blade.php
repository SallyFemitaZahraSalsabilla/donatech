@extends('layouts.admin')

{{-- [ANGGOTA 3] READ - Daftar Transaksi Donasi --}}
@section('title', 'Transaksi Donasi')

@section('actions')
    <a href="{{ route('admin.donations.create') }}" class="btn btn-primary">+ Tambah Donasi</a>
@endsection

@section('content')
<div class="card overflow-x-auto p-4">
    <form method="GET" class="mb-4 flex flex-wrap gap-2">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari order ID, nama, email..." class="form-input max-w-xs">
        <select name="status" class="form-input max-w-40">
            <option value="">Semua status</option>
            @foreach (\App\Models\Donation::STATUSES as $key => $status)
                <option value="{{ $key }}" @selected(request('status') === $key)>{{ $status['label'] }}</option>
            @endforeach
        </select>
        <select name="metode" class="form-input max-w-40">
            <option value="">Semua metode</option>
            @foreach (\App\Models\Donation::METHODS as $key => $label)
                <option value="{{ $key }}" @selected(request('metode') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <input type="date" name="dari" value="{{ request('dari') }}" class="form-input max-w-40" title="Dari tanggal">
        <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-input max-w-40" title="Sampai tanggal">
                <button class="btn btn-secondary">Cari</button>
        <a href="{{ route('admin.donations.index') }}" class="btn btn-secondary">Reset</a>
        @error('sampai') <p class="form-error w-full">{{ $message }}</p> @enderror
    </form>

    <table class="table">
        <thead>
            <tr><th>Order ID</th><th>Donatur</th><th>Program</th><th>Nominal</th><th>Metode</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr>        </thead>
        <tbody>
            @forelse ($donations as $donation)
                <tr>
                    <td>{{ $donation->order_id }}</td>
                    <td>{{ $donation->donor_name }}</td>
                    <td>{{ $donation->program->title }}</td>
                    <td>{{ rupiah($donation->amount) }}</td>
                    <td>{{ $donation->methodLabel() }}</td>
                    <td><span class="badge {{ $donation->statusClass() }}">{{ $donation->statusLabel() }}</span></td>
                    <td class="whitespace-nowrap">{{ $donation->created_at->format('d/m/Y H:i') }}</td>
                    <td class="whitespace-nowrap">
                        <a href="{{ route('admin.donations.show', $donation) }}" class="btn btn-sm btn-secondary">Detail</a>
                        <a href="{{ route('admin.donations.edit', $donation) }}" class="btn btn-sm btn-secondary">Edit</a>
                        @unless ($donation->isPaid())
                            @include('partials.delete-button', ['action' => route('admin.donations.destroy', $donation), 'name' => $donation->order_id])
                        @endunless
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-gray-500">Data tidak ditemukan.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">{{ $donations->links() }}</div>
</div>
@endsection

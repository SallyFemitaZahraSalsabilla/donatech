@extends('layouts.admin')

{{-- [ANGGOTA 4] READ - Detail Penyaluran Bantuan --}}
@section('title', 'Detail Penyaluran '.$distribution->code)

@section('actions')
    <a href="{{ route('admin.distributions.edit', $distribution) }}" class="btn btn-primary">Edit</a>
    <a href="{{ route('admin.distributions.index') }}" class="btn btn-secondary">Kembali</a>
@endsection

@section('content')
{{-- detail penyaluran --}}
<div class="card max-w-2xl p-4">
    <table class="table">
        <tr><td class="w-48 text-gray-500">Kode</td><td>{{ $distribution->code }}</td></tr>
        <tr><td class="text-gray-500">Program</td><td>{{ $distribution->program->title }}</td></tr>
        <tr><td class="text-gray-500">Penerima</td><td>{{ $distribution->beneficiary->name }}</td></tr>
        <tr><td class="text-gray-500">Alamat penerima</td><td>{{ $distribution->beneficiary->address }}, {{ $distribution->beneficiary->city }}</td></tr>
        <tr><td class="text-gray-500">Nominal</td><td class="font-bold">{{ rupiah($distribution->amount) }}</td></tr>
        <tr><td class="text-gray-500">Tanggal</td><td>{{ $distribution->distributed_at->format('d/m/Y') }}</td></tr>
        <tr><td class="text-gray-500">Status</td><td><span class="badge {{ $distribution->statusClass() }}">{{ $distribution->statusLabel() }}</span></td></tr>
        <tr><td class="text-gray-500">Keterangan</td><td>{{ $distribution->description }}</td></tr>
        <tr><td class="text-gray-500">Dicatat oleh</td><td>{{ $distribution->user?->name ?? '-' }}</td></tr>
    </table>
</div>
@endsection

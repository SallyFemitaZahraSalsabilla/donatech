@extends('layouts.app')

@section('title', $program->title)

@section('content')
<a href="{{ route('programs.index') }}" class="text-sm text-green-700 hover:underline">&larr; Kembali ke daftar program</a>

<div class="mt-3 grid gap-6 md:grid-cols-3">
    {{-- Kiri: informasi program --}}
    <div class="space-y-4 md:col-span-2">
        <div class="card p-5">
            <p class="text-sm text-gray-500">{{ $program->category->name }}</p>
            <h1 class="text-2xl font-bold">{{ $program->title }}</h1>
            <p class="mt-3 whitespace-pre-line text-gray-700">{{ $program->description }}</p>
            <p class="mt-3 text-sm text-gray-500">
                Periode: {{ $program->start_date->format('d/m/Y') }} s/d {{ $program->end_date?->format('d/m/Y') ?? '-' }}
            </p>
        </div>

        <div class="card p-5">
            <h2 class="mb-3 font-bold">Riwayat Penyaluran</h2>
            <table class="table">
                <thead><tr><th>Tanggal</th><th>Penerima</th><th>Nominal</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($distributions as $distribution)
                        <tr>
                            <td>{{ $distribution->distributed_at->format('d/m/Y') }}</td>
                            <td>{{ $distribution->beneficiary->name }}</td>
                            <td>{{ rupiah($distribution->amount) }}</td>
                            <td>{{ $distribution->statusLabel() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-gray-500">Belum ada penyaluran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card p-5">
            <h2 class="mb-3 font-bold">Donatur Terbaru</h2>
            <table class="table">
                <thead><tr><th>Nama</th><th>Nominal</th><th>Pesan</th></tr></thead>
                <tbody>
                    @forelse ($donations as $donation)
                        <tr>
                            <td>{{ $donation->publicName() }}</td>
                            <td>{{ rupiah($donation->amount) }}</td>
                            <td class="text-gray-500">{{ $donation->message ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-gray-500">Belum ada donatur.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Kanan: ringkasan dana + form donasi --}}
    <div class="space-y-4">
        <div class="card p-5">
            <p class="text-sm text-gray-500">Terkumpul</p>
            <p class="text-xl font-bold text-green-700">{{ rupiah($program->collected()) }}</p>
            <p class="mb-2 text-sm text-gray-500">dari target {{ rupiah($program->target_amount) }} ({{ $program->progress() }}%)</p>
            @include('partials.progress', ['value' => $program->progress()])
            <p class="mt-3 text-sm">Tersalurkan: <strong>{{ rupiah($program->distributed()) }}</strong></p>
            <p class="text-sm">Sisa dana: <strong>{{ rupiah($program->balance()) }}</strong></p>
        </div>

        <div class="card p-5">
            @if ($program->acceptsDonation())
                <h2 class="mb-3 font-bold">Donasi Sekarang</h2>
                <form method="POST" action="{{ route('donations.checkout', $program->slug) }}" class="space-y-3">
                    @csrf

                    @guest
                        <div>
                            <label class="form-label">Nama</label>
                            <input name="donor_name" value="{{ old('donor_name') }}" class="form-input" required>
                            @error('donor_name') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label">Email</label>
                            <input type="email" name="donor_email" value="{{ old('donor_email') }}" class="form-input" required>
                            @error('donor_email') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                    @else
                        <p class="text-sm text-gray-600">Berdonasi sebagai <strong>{{ auth()->user()->name }}</strong></p>
                    @endguest

                    <div>
                        <label class="form-label">Nominal (Rp)</label>
                        <input type="number" name="amount" min="10000" step="1000" value="{{ old('amount', 50000) }}" class="form-input" required>
                        @error('amount') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Pesan / doa (opsional)</label>
                        <textarea name="message" rows="2" class="form-input">{{ old('message') }}</textarea>
                    </div>
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="is_anonymous" value="1"> Sembunyikan nama saya
                    </label>
                    <button class="btn btn-primary w-full">Donasi</button>
                </form>
            @else
                <p class="text-gray-600">Program ini sudah tidak menerima donasi.</p>
            @endif
        </div>
    </div>
</div>
@endsection

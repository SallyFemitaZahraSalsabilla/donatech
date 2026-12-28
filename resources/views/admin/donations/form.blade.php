@extends('layouts.admin')

{{-- [ANGGOTA 3] CREATE & UPDATE - Form Transaksi Donasi (dipakai untuk tambah dan edit) --}}
@php($editing = $donation->exists)

@section('title', $editing ? 'Edit Transaksi '.$donation->order_id : 'Tambah Donasi')

@section('content')
{{-- Form dipakai bersama untuk tambah (POST ke store) dan edit (PUT ke update) --}}
<form method="POST"
      action="{{ $editing ? route('admin.donations.update', $donation) : route('admin.donations.store') }}"
      class="card max-w-2xl space-y-4 p-6">
    {{-- Token keamanan CSRF wajib ada di setiap form POST Laravel --}}
    @csrf
    {{-- HTML hanya mendukung GET/POST, jadi PUT dikirim lewat @method saat edit --}}
    @if ($editing) @method('PUT') @endif

    <div>
        <label for="program_id" class="form-label">Program donasi</label>
        {{-- old(...) mengembalikan isian sebelumnya jika validasi gagal; jika tidak, memakai data donasi --}}
        <select id="program_id" name="program_id" class="form-input" required>
            <option value="">-- Pilih program --</option>
            @foreach ($programs as $program)
                <option value="{{ $program->id }}" @selected(old('program_id', $donation->program_id) == $program->id)>{{ $program->title }}</option>
            @endforeach
        </select>
        @error('program_id') <p class="form-error">{{ $message }}</p> @enderror
    </div>

    {{-- Data donatur, nominal, metode, dan status (2 kolom di layar lebar) --}}
    <div class="grid gap-4 md:grid-cols-2">
        <div>
            <label for="donor_name" class="form-label">Nama donatur</label>
            <input id="donor_name" name="donor_name" value="{{ old('donor_name', $donation->donor_name) }}" class="form-input" required>
            @error('donor_name') <p class="form-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="donor_email" class="form-label">Email donatur</label>
            <input id="donor_email" type="email" name="donor_email" value="{{ old('donor_email', $donation->donor_email) }}" class="form-input" required>
            @error('donor_email') <p class="form-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="amount" class="form-label">Nominal (Rp)</label>
            <input id="amount" type="number" min="1000" name="amount" value="{{ old('amount', $donation->amount) }}" class="form-input" required>
            @error('amount') <p class="form-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="payment_method" class="form-label">Metode pembayaran</label>
            <select id="payment_method" name="payment_method" class="form-input" required>
                @foreach (\App\Models\Donation::METHODS as $key => $label)
                    <option value="{{ $key }}" @selected(old('payment_method', $donation->payment_method) === $key)>{{ $label }}</option>
                @endforeach
            </select>
            @error('payment_method') <p class="form-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-input" required>
                @foreach (\App\Models\Donation::STATUSES as $key => $status)
                    <option value="{{ $key }}" @selected(old('status', $donation->status) === $key)>{{ $status['label'] }}</option>
                @endforeach
            </select>
            @error('status') <p class="form-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        {{-- Pesan atau doa dari donatur (opsional) --}}
        <label for="message" class="form-label">Pesan / doa donatur</label>
        <textarea id="message" name="message" rows="2" class="form-input">{{ old('message', $donation->message) }}</textarea>
    </div>

    <div>
        {{-- Catatan internal admin --}}
        <label for="admin_note" class="form-label">Catatan admin</label>
        <input id="admin_note" name="admin_note" value="{{ old('admin_note', $donation->admin_note) }}" class="form-input">
    </div>

    {{-- Jika dicentang, nama donatur disamarkan menjadi 'Hamba Allah' di halaman publik --}}
    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_anonymous" value="1" @checked(old('is_anonymous', $donation->is_anonymous))>
        Sembunyikan nama donatur di halaman publik
    </label>

    {{-- Tombol simpan dan batal --}}
    <div class="flex gap-2">
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.donations.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection

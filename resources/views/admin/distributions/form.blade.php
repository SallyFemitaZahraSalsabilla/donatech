@extends('layouts.admin')

{{-- [ANGGOTA 4] CREATE & UPDATE - Form Penyaluran Bantuan --}}
@php($editing = $distribution->exists)

@section('title', $editing ? 'Edit Penyaluran '.$distribution->code : 'Catat Penyaluran Bantuan')

@section('content')
<form method="POST"
      action="{{ $editing ? route('admin.distributions.update', $distribution) : route('admin.distributions.store') }}"
      class="card max-w-3xl space-y-4 p-6">
    @csrf
    @if ($editing) @method('PUT') @endif

    <div>
        <label for="program_id" class="form-label">Program donasi (sumber dana)</label>
        <select id="program_id" name="program_id" class="form-input" required>
            <option value="">— Pilih program —</option>
            @foreach ($programs as $program)
                <option value="{{ $program->id }}" data-available="{{ $program->available }}" @selected(old('program_id', $distribution->program_id) == $program->id)>
                    {{ $program->title }} — dana tersedia {{ rupiah($program->available) }}
                </option>
            @endforeach
        </select>
        @error('program_id') <p class="form-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="beneficiary_id" class="form-label">Penerima bantuan</label>
        <select id="beneficiary_id" name="beneficiary_id" class="form-input" required>
            <option value="">— Pilih penerima —</option>
            @foreach ($beneficiaries as $beneficiary)
                <option value="{{ $beneficiary->id }}" @selected(old('beneficiary_id', $distribution->beneficiary_id) == $beneficiary->id)>
                    {{ $beneficiary->name }} ({{ $beneficiary->typeLabel() }}, {{ $beneficiary->city }})
                </option>
            @endforeach
        </select>
        <p class="mt-1 text-xs text-gray-500">Penerima belum ada? <a href="{{ route('admin.beneficiaries.create') }}" class="text-green-700 hover:underline">Tambah penerima baru</a>.</p>
        @error('beneficiary_id') <p class="form-error">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-5 md:grid-cols-3">
        <div>
            <label for="amount" class="form-label">Nominal (Rp)</label>
            <input id="amount" type="number" min="1000" step="1000" name="amount" value="{{ old('amount', $distribution->amount) }}" class="form-input" placeholder="Contoh: 500000" required>
            @error('amount') <p class="form-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="distributed_at" class="form-label">Tanggal penyaluran</label>
            <input id="distributed_at" type="date" name="distributed_at" value="{{ old('distributed_at', $distribution->distributed_at?->format('Y-m-d')) }}" class="form-input" required>
            @error('distributed_at') <p class="form-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-input" required>
                @foreach (\App\Models\Distribution::STATUSES as $key => $status)
                    <option value="{{ $key }}" @selected(old('status', $distribution->status) === $key)>{{ $status['label'] }}</option>
                @endforeach
            </select>
            @error('status') <p class="form-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="description" class="form-label">Keterangan penyaluran</label>
        <textarea id="description" name="description" rows="3" class="form-input" required maxlength="500" placeholder="Contoh: 50 paket sembako diserahkan langsung di balai desa.">{{ old('description', $distribution->description) }}</textarea>
        @error('description') <p class="form-error">{{ $message }}</p> @enderror
    </div>

    <p class="rounded-lg bg-yellow-50 p-3 text-xs text-yellow-800">
        Aturan transparansi: total penyaluran sebuah program tidak boleh melebihi dana donasi yang sudah berhasil terkumpul.
        Penyaluran berstatus <strong>Disalurkan</strong> akan langsung tampil di halaman Transparansi Dana.
    </p>

    <div class="flex gap-2">
        <button class="btn btn-primary">{{ $editing ? 'Simpan Perubahan' : 'Simpan Penyaluran' }}</button>
        <a href="{{ route('admin.distributions.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection

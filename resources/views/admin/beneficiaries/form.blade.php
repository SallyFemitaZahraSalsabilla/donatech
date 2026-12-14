@extends('layouts.admin')

{{-- [ANGGOTA 2] CREATE & UPDATE - Form Penerima Bantuan --}}
@php($editing = $beneficiary->exists)

@section('title', $editing ? 'Edit Penerima: '.$beneficiary->code : 'Tambah Penerima Bantuan')

@section('content')
<form method="POST"
      action="{{ $editing ? route('admin.beneficiaries.update', $beneficiary) : route('admin.beneficiaries.store') }}"
      class="card max-w-3xl space-y-4 p-6">
    @csrf
    @if ($editing) @method('PUT') @endif

    <div class="grid gap-5 md:grid-cols-3">
        <div class="md:col-span-2">
            <label for="name" class="form-label">Nama penerima</label>
            <input id="name" name="name" value="{{ old('name', $beneficiary->name) }}" class="form-input" required maxlength="150">
            @error('name') <p class="form-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="type" class="form-label">Jenis</label>
            <select id="type" name="type" class="form-input" required>
                @foreach (\App\Models\Beneficiary::TYPES as $key => $label)
                    <option value="{{ $key }}" @selected(old('type', $beneficiary->type) === $key)>{{ $label }}</option>
                @endforeach
            </select>
            @error('type') <p class="form-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid gap-5 md:grid-cols-2">
        <div>
            <label for="contact_person" class="form-label">Nama kontak / penanggung jawab</label>
            <input id="contact_person" name="contact_person" value="{{ old('contact_person', $beneficiary->contact_person) }}" class="form-input" maxlength="100">
            @error('contact_person') <p class="form-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="phone" class="form-label">No. HP</label>
            <input id="phone" name="phone" value="{{ old('phone', $beneficiary->phone) }}" class="form-input" maxlength="20">
            @error('phone') <p class="form-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid gap-5 md:grid-cols-3">
        <div class="md:col-span-2">
            <label for="address" class="form-label">Alamat</label>
            <input id="address" name="address" value="{{ old('address', $beneficiary->address) }}" class="form-input" required maxlength="255">
            @error('address') <p class="form-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="city" class="form-label">Kota / Kabupaten</label>
            <input id="city" name="city" value="{{ old('city', $beneficiary->city) }}" class="form-input" required maxlength="100">
            @error('city') <p class="form-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="notes" class="form-label">Catatan</label>
        <textarea id="notes" name="notes" rows="3" class="form-input" placeholder="Kondisi penerima, kebutuhan, dsb.">{{ old('notes', $beneficiary->notes) }}</textarea>
        @error('notes') <p class="form-error">{{ $message }}</p> @enderror
    </div>

    <label class="flex items-center gap-2 text-sm text-gray-700">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" class="size-4 rounded border-gray-300" @checked(old('is_active', $beneficiary->is_active))>
        Penerima aktif (dapat dipilih saat mencatat penyaluran)
    </label>

    <div class="flex gap-2">
        <button class="btn btn-primary">{{ $editing ? 'Simpan Perubahan' : 'Simpan' }}</button>
        <a href="{{ route('admin.beneficiaries.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection

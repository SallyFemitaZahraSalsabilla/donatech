@extends('layouts.admin')

{{-- [ANGGOTA 1] CREATE & UPDATE - Form Program Donasi --}}
@php($editing = $program->exists)

@section('title', $editing ? 'Edit Program: '.$program->code : 'Tambah Program Donasi')

@section('content')
<form method="POST"
      action="{{ $editing ? route('admin.programs.update', $program) : route('admin.programs.store') }}"
      class="card max-w-4xl space-y-4 p-6">
    @csrf
    @if ($editing) @method('PUT') @endif

    <div class="grid gap-5 md:grid-cols-3">
        <div class="md:col-span-2">
            <label for="title" class="form-label">Nama program</label>
            <input id="title" name="title" value="{{ old('title', $program->title) }}" class="form-input" required maxlength="150">
            @error('title') <p class="form-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="category_id" class="form-label">Kategori</label>
            <select id="category_id" name="category_id" class="form-input" required>
                <option value="">— Pilih kategori —</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $program->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id') <p class="form-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="summary" class="form-label">Ringkasan singkat</label>
        <input id="summary" name="summary" value="{{ old('summary', $program->summary) }}" class="form-input" required maxlength="255">
        <p class="mt-1 text-xs text-gray-500">Ditampilkan pada kartu program di halaman publik.</p>
        @error('summary') <p class="form-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="description" class="form-label">Deskripsi lengkap</label>
        <textarea id="description" name="description" rows="6" class="form-input" required>{{ old('description', $program->description) }}</textarea>
        @error('description') <p class="form-error">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-5 md:grid-cols-4">
        <div>
            <label for="target_amount" class="form-label">Target dana (Rp)</label>
            <input id="target_amount" type="number" min="100000" step="1000" name="target_amount" value="{{ old('target_amount', $program->target_amount) }}" class="form-input" required>
            @error('target_amount') <p class="form-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="start_date" class="form-label">Tanggal mulai</label>
            <input id="start_date" type="date" name="start_date" value="{{ old('start_date', $program->start_date?->format('Y-m-d')) }}" class="form-input" required>
            @error('start_date') <p class="form-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="end_date" class="form-label">Tanggal berakhir</label>
            <input id="end_date" type="date" name="end_date" value="{{ old('end_date', $program->end_date?->format('Y-m-d')) }}" class="form-input">
            @error('end_date') <p class="form-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-input" required>
                @foreach (\App\Models\Program::STATUSES as $key => $status)
                    <option value="{{ $key }}" @selected(old('status', $program->status) === $key)>{{ $status['label'] }}</option>
                @endforeach
            </select>
            @error('status') <p class="form-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <p class="rounded-lg bg-gray-50 p-3 text-xs text-gray-500">
        Status <strong>Draft</strong> tidak tampil di website. Hanya program berstatus <strong>Aktif</strong> yang dapat menerima donasi.
    </p>

    <div class="flex gap-2">
        <button class="btn btn-primary">{{ $editing ? 'Simpan Perubahan' : 'Simpan Program' }}</button>
        <a href="{{ route('admin.programs.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection

@extends('layouts.admin')

{{-- [ANGGOTA 1] CREATE & UPDATE - Form Kategori --}}
@php($editing = $category->exists)

@section('title', $editing ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
<form method="POST"
      action="{{ $editing ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
      class="card max-w-2xl space-y-4 p-6">
    @csrf
    @if ($editing) @method('PUT') @endif

    <div>
        <label for="name" class="form-label">Nama kategori</label>
        <input id="name" name="name" value="{{ old('name', $category->name) }}" class="form-input" required maxlength="100">
        @error('name') <p class="form-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <p class="form-label">Warna label</p>
        <div class="flex flex-wrap gap-2">
            @foreach (\App\Models\Category::COLORS as $key => $color)
                <label class="cursor-pointer">
                    <input type="radio" name="color" value="{{ $key }}" class="peer sr-only" @checked(old('color', $category->color) === $key)>
                    <span class="badge {{ $color['class'] }} px-3 py-1.5 ring-offset-2 peer-checked:ring-2 peer-checked:ring-gray-500">{{ $color['label'] }}</span>
                </label>
            @endforeach
        </div>
        @error('color') <p class="form-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="description" class="form-label">Deskripsi</label>
        <textarea id="description" name="description" rows="3" class="form-input">{{ old('description', $category->description) }}</textarea>
        @error('description') <p class="form-error">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-2">
        <button class="btn btn-primary">{{ $editing ? 'Simpan Perubahan' : 'Simpan' }}</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection

@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')
    <h1 class="text-2xl font-bold text-gray-800">Buat password baru</h1>
    <p class="mt-1 text-sm text-gray-500">Masukkan password baru untuk akun Anda.</p>

    <form method="POST" action="{{ route('password.store') }}" class="mt-8 space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $email) }}" class="form-input" required>
            @error('email') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="form-label">Password baru</label>
            <input id="password" type="password" name="password" class="form-input" required autofocus autocomplete="new-password">
            @error('password') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="form-label">Ulangi password baru</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-input" required autocomplete="new-password">
        </div>

        <button class="btn btn-primary w-full">Simpan password baru</button>
    </form>
@endsection

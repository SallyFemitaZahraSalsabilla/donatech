@extends('layouts.auth')

@section('title', 'Daftar')

@section('content')
    <h1 class="text-2xl font-bold text-gray-800">Daftar sebagai donatur</h1>
    <p class="mt-1 text-sm text-gray-500">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-green-700 hover:underline">Masuk</a></p>

    <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5">
        @csrf
        <div>
            <label for="name" class="form-label">Nama lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-input" required autofocus autocomplete="name">
            @error('name') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="email" class="form-label">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-input" required autocomplete="username">
                @error('email') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="phone" class="form-label">No. HP <span class="text-gray-400">(opsional)</span></label>
                <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" class="form-input" autocomplete="tel">
                @error('phone') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label for="password" class="form-label">Password</label>
            <input id="password" type="password" name="password" class="form-input" required autocomplete="new-password">
            <p class="mt-1 text-xs text-gray-500">Minimal 8 karakter.</p>
            @error('password') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="form-label">Ulangi password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-input" required autocomplete="new-password">
        </div>

        <button class="btn btn-primary w-full">Daftar</button>
    </form>
@endsection

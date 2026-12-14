@extends('layouts.auth')

@section('title', 'Lupa Password')

@section('content')
    <h1 class="text-2xl font-bold text-gray-800">Lupa password?</h1>
    <p class="mt-1 text-sm text-gray-500">Masukkan email akun Anda. Kami akan mengirimkan link untuk membuat password baru.</p>

    <form method="POST" action="{{ route('password.email') }}" class="mt-8 space-y-5">
        @csrf
        <div>
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-input" required autofocus>
            @error('email') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <button class="btn btn-primary w-full">Kirim link reset password</button>
    </form>

    @if (config('mail.default') === 'log')
        <p class="mt-6 rounded-lg bg-yellow-50 p-3 text-xs text-yellow-800">
            Mode pengembangan: email tidak benar-benar dikirim. Buka file <code>storage/logs/laravel.log</code> lalu salin link reset password dari sana.
        </p>
    @endif

    <p class="mt-6 text-center text-sm"><a href="{{ route('login') }}" class="text-green-700 hover:underline">&larr; Kembali ke halaman masuk</a></p>
@endsection

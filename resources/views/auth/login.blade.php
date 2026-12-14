@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <h1 class="text-2xl font-bold text-gray-800">Masuk ke akun Anda</h1>
    <p class="mt-1 text-sm text-gray-500">Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-green-700 hover:underline">Daftar sebagai donatur</a></p>

    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
        @csrf
        <div>
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-input" required autofocus autocomplete="username">
            @error('email') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <div class="flex items-center justify-between">
                <label for="password" class="form-label">Password</label>
                <a href="{{ route('password.request') }}" class="mb-1.5 text-xs font-medium text-green-700 hover:underline">Lupa password?</a>
            </div>
            <input id="password" type="password" name="password" class="form-input" required autocomplete="current-password">
            @error('password') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <label class="flex items-center gap-2 text-sm text-gray-600">
            <input type="checkbox" name="remember" class="size-4 rounded border-gray-300 text-green-600"> Ingat saya
        </label>

        <button class="btn btn-primary w-full">Masuk</button>
    </form>

    @if (app()->isLocal())
        <div class="mt-8 rounded-lg border border-dashed border-gray-300 bg-white p-4 text-xs text-gray-600">
            <p class="mb-2 font-semibold text-gray-700">Akun demo (password: <code>password</code>)</p>
            <ul class="space-y-1 font-mono">
                <li>admin@donatech.test — Admin</li>
                <li>pengelola@donatech.test — Pengelola Penyaluran</li>
                <li>donatur@donatech.test — Donatur</li>
            </ul>
        </div>
    @endif
@endsection

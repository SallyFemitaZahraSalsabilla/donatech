<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - DONATECH</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-gray-100 p-4 text-gray-800">
    <div class="w-full max-w-md">
        <a href="{{ route('home') }}" class="mb-4 block text-center text-2xl font-bold text-green-700">DONATECH</a>
        <div class="card p-6">
            @include('partials.flash')
            @yield('content')
        </div>
    </div>
</body>
</html>

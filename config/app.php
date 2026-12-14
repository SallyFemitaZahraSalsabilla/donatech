<?php

/*
|--------------------------------------------------------------------------
| Konfigurasi tambahan aplikasi
|--------------------------------------------------------------------------
|
| Sejak Laravel 11, nilai yang tidak ditulis di sini otomatis diambil dari
| konfigurasi bawaan framework. Kita hanya menimpa zona waktu agar tanggal
| transaksi tercatat dalam WIB.
|
*/

return [

    'timezone' => env('APP_TIMEZONE', 'Asia/Jakarta'),

];

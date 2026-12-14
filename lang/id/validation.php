<?php

/*
| Pesan validasi berbahasa Indonesia. Aturan yang tidak tercantum di sini
| otomatis memakai pesan bahasa Inggris bawaan Laravel.
*/

return [
    'accepted' => ':attribute harus disetujui.',
    'after_or_equal' => ':attribute harus berupa tanggal setelah atau sama dengan :date.',
    'before_or_equal' => ':attribute harus berupa tanggal sebelum atau sama dengan :date.',
    'boolean' => ':attribute harus bernilai benar atau salah.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'current_password' => 'Password salah.',
    'date' => ':attribute bukan tanggal yang valid.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'exists' => ':attribute yang dipilih tidak valid.',
    'in' => ':attribute yang dipilih tidak valid.',
    'integer' => ':attribute harus berupa bilangan bulat.',
    'lowercase' => ':attribute harus menggunakan huruf kecil.',
    'max' => [
        'numeric' => ':attribute tidak boleh lebih dari :max.',
        'string' => ':attribute tidak boleh lebih dari :max karakter.',
    ],
    'min' => [
        'numeric' => ':attribute minimal :min.',
        'string' => ':attribute minimal :min karakter.',
    ],
    'numeric' => ':attribute harus berupa angka.',
    'password' => [
        'letters' => ':attribute harus mengandung minimal satu huruf.',
        'mixed' => ':attribute harus mengandung huruf besar dan huruf kecil.',
        'numbers' => ':attribute harus mengandung minimal satu angka.',
        'symbols' => ':attribute harus mengandung minimal satu simbol.',
        'uncompromised' => ':attribute ini pernah bocor di internet. Silakan gunakan password lain.',
    ],
    'required' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'unique' => ':attribute sudah digunakan.',

    'attributes' => [
        'name' => 'nama',
        'email' => 'email',
        'phone' => 'nomor HP',
        'password' => 'password',
        'role' => 'role',
        'title' => 'nama program',
        'summary' => 'ringkasan',
        'description' => 'deskripsi',
        'category_id' => 'kategori',
        'target_amount' => 'target dana',
        'start_date' => 'tanggal mulai',
        'end_date' => 'tanggal berakhir',
        'status' => 'status',
        'color' => 'warna',
        'type' => 'jenis penerima',
        'contact_person' => 'nama kontak',
        'address' => 'alamat',
        'city' => 'kota/kabupaten',
        'notes' => 'catatan',
        'program_id' => 'program',
        'beneficiary_id' => 'penerima',
        'donor_name' => 'nama donatur',
        'donor_email' => 'email donatur',
        'amount' => 'nominal',
        'message' => 'pesan/doa',
        'payment_method' => 'metode pembayaran',
        'paid_at' => 'tanggal bayar',
        'admin_note' => 'catatan admin',
        'distributed_at' => 'tanggal penyaluran',
    ],
];

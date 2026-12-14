<?php

namespace Database\Seeders;

use App\Models\Beneficiary;
use App\Models\Category;
use App\Models\Distribution;
use App\Models\Donation;
use App\Models\Program;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Data contoh untuk demo presentasi.
 *
 * Akun login (password semuanya: password)
 *   admin@donatech.test      -> Admin
 *   pengelola@donatech.test  -> Pengelola Penyaluran
 *   donatur@donatech.test    -> Donatur
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(2026); // agar data contoh selalu sama setiap kali di-seed

        // ------------------------------------------------------------ Users
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@donatech.test',
            'phone' => '081200000001',
            'role' => User::ROLE_ADMIN,
            'password' => 'password',
        ]);

        $pengelola = User::create([
            'name' => 'Pengelola Penyaluran',
            'email' => 'pengelola@donatech.test',
            'phone' => '081200000002',
            'role' => User::ROLE_PENGELOLA,
            'password' => 'password',
        ]);

        $donatur = User::create([
            'name' => 'Budi Santoso',
            'email' => 'donatur@donatech.test',
            'phone' => '081200000003',
            'role' => User::ROLE_DONATUR,
            'password' => 'password',
        ]);

        // ------------------------------------------------------- Categories
        $categories = collect([
            ['Bencana Alam', 'rose', 'Bantuan tanggap darurat dan pemulihan pascabencana.'],
            ['Pendidikan', 'sky', 'Beasiswa, perlengkapan sekolah, dan sarana belajar.'],
            ['Kesehatan', 'emerald', 'Biaya pengobatan dan layanan kesehatan masyarakat.'],
            ['Pangan', 'amber', 'Paket sembako dan program ketahanan pangan.'],
            ['Sosial & Kemanusiaan', 'violet', 'Bantuan untuk lansia, yatim, dan kelompok rentan.'],
        ])->mapWithKeys(fn ($c) => [$c[0] => Category::create([
            'name' => $c[0],
            'color' => $c[1],
            'description' => $c[2],
        ])]);

        // --------------------------------------------------------- Programs
        $programsData = [
            ['Bencana Alam', 'Bantuan Darurat Banjir Purworejo', 'Paket logistik dan air bersih untuk warga terdampak banjir.', 20_000_000, 'aktif', -50, 30],
            ['Pendidikan', 'Beasiswa Mahasiswa Kurang Mampu', 'Bantuan biaya kuliah satu semester untuk mahasiswa berprestasi.', 15_000_000, 'aktif', -45, 45],
            ['Pangan', 'Paket Sembako untuk Lansia', 'Sembako bulanan untuk lansia yang hidup sendiri.', 10_000_000, 'selesai', -90, -5],
            ['Kesehatan', 'Operasi Katarak Gratis', 'Membantu biaya operasi katarak bagi warga prasejahtera.', 25_000_000, 'aktif', -30, 60],
            ['Pendidikan', 'Renovasi Perpustakaan Desa', 'Perbaikan atap, rak buku, dan pengadaan buku bacaan anak.', 30_000_000, 'aktif', -20, 70],
            ['Sosial & Kemanusiaan', 'Santunan Anak Yatim', 'Santunan rutin dan perlengkapan sekolah untuk anak yatim.', 12_000_000, 'aktif', -40, 20],
            ['Bencana Alam', 'Pemulihan Pascagempa', 'Program pemulihan rumah warga yang rusak akibat gempa.', 50_000_000, 'draft', 5, 120],
        ];

        $programs = collect($programsData)->map(function ($p) use ($categories) {
            return Program::create([
                'category_id' => $categories[$p[0]]->id,
                'title' => $p[1],
                'summary' => $p[2],
                'description' => $p[2]."\n\nDana yang terkumpul akan disalurkan secara bertahap dan setiap penyaluran dicatat di halaman transparansi DONATECH sehingga donatur dapat memantau penggunaan dananya.",
                'target_amount' => $p[3],
                'status' => $p[4],
                'start_date' => now()->addDays($p[5])->toDateString(),
                'end_date' => now()->addDays($p[6])->toDateString(),
            ]);
        });

        // ----------------------------------------------------- Beneficiaries
        $beneficiaries = collect([
            ['Posko Bencana Kec. Bagelen', 'komunitas', 'Pak Suroso', 'Jl. Raya Bagelen No. 5', 'Purworejo'],
            ['Panti Asuhan Al-Ikhlas', 'lembaga', 'Ibu Siti Aminah', 'Jl. Mayjend Sutoyo No. 12', 'Purworejo'],
            ['Keluarga Bapak Sarno', 'keluarga', 'Sarno', 'Dusun Krajan RT 02/RW 01', 'Kutoarjo'],
            ['Mbah Painem', 'individu', 'Painem', 'Desa Loano RT 01/RW 03', 'Purworejo'],
            ['Perpustakaan Desa Cendekia', 'lembaga', 'Mas Rizky', 'Balai Desa Kaliboto', 'Bener'],
            ['Kelompok Tani Makmur', 'komunitas', 'Pak Joko', 'Desa Gebang RT 04/RW 02', 'Purworejo'],
        ])->map(fn ($b) => Beneficiary::create([
            'name' => $b[0],
            'type' => $b[1],
            'contact_person' => $b[2],
            'phone' => '08'.mt_rand(1100000000, 1399999999),
            'address' => $b[3],
            'city' => $b[4],
            'is_active' => true,
        ]));

        // -------------------------------------------------------- Donations
        $names = ['Andi Pratama', 'Siti Nurhaliza', 'Rina Wulandari', 'Dewi Lestari', 'Agus Setiawan',
            'Fajar Nugroho', 'Lina Marlina', 'Hendra Wijaya', 'Yusuf Maulana', 'Putri Ayu',
            'Rudi Hartono', 'Nanda Saputra', 'Wahyu Hidayat', 'Maya Sari', 'Eko Prasetyo'];
        $messages = [null, 'Semoga bermanfaat.', 'Semoga cepat pulih.', 'Bismillah, sedikit bantuan.', null, 'Tetap semangat!'];
        $amounts = [25_000, 50_000, 100_000, 150_000, 200_000, 250_000, 500_000, 1_000_000];

        foreach ($programs->where('status', '!=', 'draft') as $program) {
            $count = mt_rand(10, 18);

            for ($i = 0; $i < $count; $i++) {
                $date = Carbon::parse($program->start_date)->addDays(mt_rand(0, 40))->setTime(mt_rand(7, 21), mt_rand(0, 59));
                if ($date->isFuture()) {
                    $date = now()->subHours(mt_rand(1, 48));
                }

                $isDonatur = mt_rand(1, 6) === 1;
                $name = $isDonatur ? $donatur->name : $names[array_rand($names)];
                $roll = mt_rand(1, 100);
                $status = $roll <= 85 ? Donation::STATUS_PAID : ($roll <= 93 ? Donation::STATUS_PENDING : Donation::STATUS_FAILED);

                $donation = new Donation([
                    'program_id' => $program->id,
                    'user_id' => $isDonatur ? $donatur->id : null,
                    'donor_name' => $name,
                    'donor_email' => $isDonatur ? $donatur->email : Str::slug($name, '.').'@mail.test',
                    'is_anonymous' => mt_rand(1, 5) === 1,
                    'amount' => $amounts[array_rand($amounts)] * mt_rand(1, 3),
                    'message' => $messages[array_rand($messages)],
                    'payment_method' => mt_rand(1, 4) === 1 ? 'tunai' : 'transfer',
                    'status' => $status,
                    'paid_at' => $status === Donation::STATUS_PAID ? $date : null,
                ]);
                $donation->order_id = 'DNT-'.$date->format('Ymd').'-'.Str::upper(Str::random(6));
                $donation->created_at = $date;
                $donation->updated_at = $date;
                $donation->save();
            }
        }

        // ---------------------------------------------------- Distributions
        // Penyaluran tidak boleh melebihi dana terkumpul pada masing-masing program.
        $plan = [
            // [index program, index penerima, persen dari dana terkumpul, status]
            [0, 0, 45, Distribution::STATUS_DONE],
            [0, 2, 20, Distribution::STATUS_DONE],
            [1, 1, 50, Distribution::STATUS_DONE],
            [2, 3, 60, Distribution::STATUS_DONE],
            [2, 1, 35, Distribution::STATUS_DONE],
            [3, 2, 30, Distribution::STATUS_PLANNED],
            [4, 4, 40, Distribution::STATUS_DONE],
            [5, 1, 55, Distribution::STATUS_DONE],
        ];

        foreach ($plan as [$pi, $bi, $pct, $status]) {
            $program = $programs[$pi];
            $collected = $program->donations()->where('status', Donation::STATUS_PAID)->sum('amount');
            $amount = (int) (floor($collected * $pct / 100 / 1000) * 1000);

            if ($amount <= 0) {
                continue;
            }

            Distribution::create([
                'program_id' => $program->id,
                'beneficiary_id' => $beneficiaries[$bi]->id,
                'user_id' => $pengelola->id,
                'amount' => $amount,
                'distributed_at' => $status === Distribution::STATUS_DONE
                    ? now()->subDays(mt_rand(1, 20))->toDateString()
                    : now()->addDays(mt_rand(3, 14))->toDateString(),
                'status' => $status,
                'description' => 'Penyaluran '.strtolower($program->title).' kepada '.$beneficiaries[$bi]->name.'.',
            ]);
        }

        $this->command?->info('Data contoh DONATECH berhasil dibuat. Login admin: admin@donatech.test / password');
    }
}

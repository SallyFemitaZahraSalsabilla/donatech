<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Donasi dari halaman publik.
 * Donasi dicatat dengan status "Menunggu", lalu donatur transfer ke rekening
 * yayasan. Admin mengubah status menjadi "Berhasil" setelah dana diterima.
 *
 * Route: POST /donasi/{program} (store) dan GET /donasi/{orderId} (show), di routes/web.php.
 */
class DonationCheckoutController extends Controller
{
    /** Simpan donasi baru dari form di halaman program. */
    public function store(Request $request, Program $program): RedirectResponse
    {
        // Tolak donasi jika program sudah tidak menerima donasi.
        if (! $program->acceptsDonation()) {
            return back()->with('error', 'Program ini sudah tidak menerima donasi.');
        }

        // Pengguna yang sedang login (null jika donatur adalah tamu).
        $user = $request->user();

        // Validasi form donasi: nominal minimal Rp10.000; nama dan email hanya wajib untuk tamu
        // (donatur yang login memakai data akunnya).
        $data = $request->validate([
            'amount' => ['required', 'integer', 'min:10000'],
            'donor_name' => [$user ? 'nullable' : 'required', 'string', 'max:100'],
            'donor_email' => [$user ? 'nullable' : 'required', 'email', 'max:150'],
            'message' => ['nullable', 'string', 'max:500'],
        ]);

        // Simpan donasi berstatus Menunggu; admin yang mengubahnya menjadi Berhasil setelah dana masuk.
        $donation = Donation::create([
            'program_id' => $program->id,
            'user_id' => $user?->id,
            'donor_name' => $user ? $user->name : $data['donor_name'],
            'donor_email' => $user ? $user->email : $data['donor_email'],
            'is_anonymous' => $request->boolean('is_anonymous'),
            'amount' => $data['amount'],
            'message' => $data['message'] ?? null,
            'payment_method' => 'transfer',
            'status' => Donation::STATUS_PENDING,
        ]);

        // Arahkan donatur ke halaman status donasi (berisi Order ID dan info transfer).
        return redirect()->route('donations.show', $donation->order_id);
    }

    /** Halaman status donasi + instruksi transfer. */
    public function show(string $orderId): View
    {
        // Cari berdasarkan Order ID; firstOrFail menampilkan halaman 404 jika tidak ditemukan.
        $donation = Donation::with('program')->where('order_id', $orderId)->firstOrFail();

        return view('donations.show', compact('donation'));
    }
}

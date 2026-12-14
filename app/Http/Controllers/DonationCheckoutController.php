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
 */
class DonationCheckoutController extends Controller
{
    public function store(Request $request, Program $program): RedirectResponse
    {
        if (! $program->acceptsDonation()) {
            return back()->with('error', 'Program ini sudah tidak menerima donasi.');
        }

        $user = $request->user();

        $data = $request->validate([
            'amount' => ['required', 'integer', 'min:10000'],
            'donor_name' => [$user ? 'nullable' : 'required', 'string', 'max:100'],
            'donor_email' => [$user ? 'nullable' : 'required', 'email', 'max:150'],
            'message' => ['nullable', 'string', 'max:500'],
        ]);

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

        return redirect()->route('donations.show', $donation->order_id);
    }

    /** Halaman status donasi + instruksi transfer. */
    public function show(string $orderId): View
    {
        $donation = Donation::with('program')->where('order_id', $orderId)->firstOrFail();

        return view('donations.show', compact('donation'));
    }
}

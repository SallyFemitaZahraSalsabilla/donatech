<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * [ANGGOTA 3] CRUD Transaksi Donasi.
 * Transaksi yang sudah "Berhasil" tidak boleh dihapus karena sudah masuk laporan transparansi.
 */
class DonationController extends Controller
{
    /** READ - tabel transaksi + pencarian + filter status + filter tanggal. */
    public function index(Request $request): View
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        $donations = Donation::with('program')
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('order_id', 'like', '%'.$request->q.'%')
                        ->orWhere('donor_name', 'like', '%'.$request->q.'%')
                        ->orWhere('donor_email', 'like', '%'.$request->q.'%');
                });
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('metode'), fn ($q) => $q->where('payment_method', $request->metode))
            ->when($request->filled('dari'), fn ($q) => $q->whereDate('created_at', '>=', $request->dari))
            ->when($request->filled('sampai'), fn ($q) => $q->whereDate('created_at', '<=', $request->sampai))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.donations.index', compact('donations'));
    }

    /** CREATE - form tambah donasi. */
    public function create(): View
    {
        return view('admin.donations.form', [
            'donation' => new Donation(['payment_method' => 'tunai', 'status' => Donation::STATUS_PAID]),
            'programs' => Program::orderBy('title')->get(['id', 'title']),
        ]);
    }

    /** CREATE - simpan donasi baru. */
    public function store(Request $request): RedirectResponse
    {
        $donation = Donation::create($this->validated($request));

        return redirect()->route('admin.donations.index')
            ->with('success', 'Transaksi '.$donation->order_id.' berhasil disimpan.');
    }

    /** READ - detail transaksi. */
    public function show(Donation $donation): View
    {
        $donation->load('program', 'user');

        return view('admin.donations.show', compact('donation'));
    }

    /** UPDATE - form edit. */
    public function edit(Donation $donation): View
    {
        return view('admin.donations.form', [
            'donation' => $donation,
            'programs' => Program::orderBy('title')->get(['id', 'title']),
        ]);
    }

    /** UPDATE - simpan perubahan. */
    public function update(Request $request, Donation $donation): RedirectResponse
    {
        $donation->update($this->validated($request, $donation));

        return redirect()->route('admin.donations.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    /** DELETE - hanya transaksi yang belum berhasil yang boleh dihapus. */
    public function destroy(Donation $donation): RedirectResponse
    {
        if ($donation->isPaid()) {
            return back()->with('error', 'Transaksi yang sudah berhasil tidak dapat dihapus.');
        }

        $donation->delete();

        return redirect()->route('admin.donations.index')->with('success', 'Transaksi berhasil dihapus.');
    }

    private function validated(Request $request, ?Donation $donation = null): array
    {
        $data = $request->validate([
            'program_id' => ['required', 'exists:programs,id'],
            'donor_name' => ['required', 'string', 'max:100'],
            'donor_email' => ['required', 'email', 'max:150'],
            'amount' => ['required', 'integer', 'min:1000'],
            'payment_method' => ['required', Rule::in(array_keys(Donation::METHODS))],
            'status' => ['required', Rule::in(array_keys(Donation::STATUSES))],
            'message' => ['nullable', 'string', 'max:500'],
            'admin_note' => ['nullable', 'string', 'max:255'],
        ]);

        $data['is_anonymous'] = $request->boolean('is_anonymous');
        // Tanggal bayar diisi otomatis saat status "Berhasil" (tanggal lama dipertahankan saat edit).
        $data['paid_at'] = $data['status'] === Donation::STATUS_PAID ? ($donation?->paid_at ?? now()) : null;

        return $data;
    }
}

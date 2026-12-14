<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Beneficiary;
use App\Models\Distribution;
use App\Models\Donation;
use App\Models\Program;
use Illuminate\View\View;

/**
 * [KELOMPOK] Dashboard admin: ringkasan angka + transaksi terbaru.
 */
class DashboardController extends Controller
{
    public function index(): View
    {
        $totalIn = Donation::where('status', Donation::STATUS_PAID)->sum('amount');
        $totalOut = Distribution::where('status', Distribution::STATUS_DONE)->sum('amount');

        $stats = [
            'total_in' => $totalIn,
            'total_out' => $totalOut,
            'balance' => $totalIn - $totalOut,
            'active_programs' => Program::where('status', 'aktif')->count(),
            'pending' => Donation::where('status', Donation::STATUS_PENDING)->count(),
            'beneficiaries' => Beneficiary::where('is_active', true)->count(),
        ];

        $recentDonations = Donation::with('program')->latest()->limit(10)->get();

        return view('admin.dashboard', compact('stats', 'recentDonations'));
    }
}

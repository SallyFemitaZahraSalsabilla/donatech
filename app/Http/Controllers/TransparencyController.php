<?php

namespace App\Http\Controllers;

use App\Models\Distribution;
use App\Models\Donation;
use App\Models\Program;
use Illuminate\View\View;

/**
 * Halaman Transparansi Dana: siapa pun dapat melihat dana masuk, dana tersalur,
 * dan sisa dana setiap program.
 */
class TransparencyController extends Controller
{
    public function __invoke(): View
    {
        $programs = Program::with('category')->withFunds()
            ->whereIn('status', ['aktif', 'selesai', 'ditutup'])
            ->orderBy('title')
            ->get();

        // total dana
        $totals = [
            'collected' => (int) Donation::where('status', Donation::STATUS_PAID)->sum('amount'),
            'distributed' => (int) Distribution::where('status', Distribution::STATUS_DONE)->sum('amount'),
            'planned' => (int) Distribution::where('status', Distribution::STATUS_PLANNED)->sum('amount'),
            'transactions' => Donation::where('status', Donation::STATUS_PAID)->count(),
        ];
        $totals['balance'] = $totals['collected'] - $totals['distributed'];

        // penyaluran terbaru
        $distributions = Distribution::with(['program', 'beneficiary'])
            ->latest('distributed_at')
            ->limit(20)
            ->get();

        return view('transparency', compact('programs', 'totals', 'distributions'));
    }
}

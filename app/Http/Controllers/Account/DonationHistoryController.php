<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Riwayat donasi milik donatur yang sedang login.
 */
class DonationHistoryController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $donations = $user->donations()
            ->with('program')
            ->when($request->filled('q'), fn ($q) => $q->where(function ($w) use ($request) {
                $w->where('order_id', 'like', '%'.$request->q.'%')
                    ->orWhereHas('program', fn ($p) => $p->where('title', 'like', '%'.$request->q.'%'));
            }))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $summary = [
            'total' => (int) $user->donations()->where('status', 'paid')->sum('amount'),
            'count' => $user->donations()->where('status', 'paid')->count(),
            'programs' => $user->donations()->where('status', 'paid')->distinct('program_id')->count('program_id'),
        ];

        return view('account.donations', compact('donations', 'summary'));
    }
}

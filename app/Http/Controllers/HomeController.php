<?php

namespace App\Http\Controllers;

use App\Models\Distribution;
use App\Models\Donation;
use App\Models\Program;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $programs = Program::with('category')->withFunds()
            ->active()
            ->latest('start_date')
            ->limit(6)
            ->get();

        $stats = [
            'collected' => (int) Donation::where('status', Donation::STATUS_PAID)->sum('amount'),
            'distributed' => (int) Distribution::where('status', Distribution::STATUS_DONE)->sum('amount'),
            'donors' => Donation::where('status', Donation::STATUS_PAID)->distinct('donor_email')->count('donor_email'),
            'programs' => Program::whereIn('status', ['aktif', 'selesai'])->count(),
        ];

        return view('home', compact('programs', 'stats'));
    }
}

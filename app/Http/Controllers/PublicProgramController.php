<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Donation;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicProgramController extends Controller
{
    public function index(Request $request): View
    {
        $programs = Program::with('category')->withFunds()
            ->whereIn('status', ['aktif', 'selesai'])
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%'.$request->q.'%'))
            ->when($request->filled('kategori'), fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $request->kategori)))
            ->orderByRaw("FIELD(status, 'aktif', 'selesai')")
            ->latest('start_date')
            ->paginate(9)
            ->withQueryString();

        return view('programs.index', [
            'programs' => $programs,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function show(Program $program): View
    {
        abort_if($program->status === 'draft', 404);

        $program->load('category');

        return view('programs.show', [
            'program' => $program,
            'donations' => $program->donations()
                ->where('status', Donation::STATUS_PAID)
                ->latest('paid_at')
                ->limit(10)
                ->get(),
            'distributions' => $program->distributions()
                ->with('beneficiary')
                ->latest('distributed_at')
                ->get(),
        ]);
    }
}

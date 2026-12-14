<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * [ANGGOTA 1] CRUD Program Donasi.
 */
class ProgramController extends Controller
{
    /** READ - tabel program + pencarian, filter kategori, filter status, pagination. */
    public function index(Request $request): View
    {
        $programs = Program::query()
            ->with('category')
            ->withFunds()
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('title', 'like', '%'.$request->q.'%')
                        ->orWhere('code', 'like', '%'.$request->q.'%');
                });
            })
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->category))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.programs.index', [
            'programs' => $programs,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.programs.form', [
            'program' => new Program(['status' => 'draft', 'start_date' => now()]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $program = Program::create($this->validated($request));

        return redirect()->route('admin.programs.show', $program)
            ->with('success', 'Program "'.$program->title.'" berhasil ditambahkan.');
    }

    /** READ - detail program beserta ringkasan dana. */
    public function show(Program $program): View
    {
        $program->load('category')->loadSum(['donations as collected_amount' => fn ($q) => $q->where('status', 'paid')], 'amount');

        return view('admin.programs.show', [
            'program' => $program,
            'donations' => $program->donations()->latest()->limit(10)->get(),
            'distributions' => $program->distributions()->with('beneficiary')->latest('distributed_at')->get(),
        ]);
    }

    public function edit(Program $program): View
    {
        return view('admin.programs.form', [
            'program' => $program,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Program $program): RedirectResponse
    {
        $program->update($this->validated($request));

        return redirect()->route('admin.programs.index')->with('success', 'Program berhasil diperbarui.');
    }

    /**
     * DELETE - program yang sudah menerima donasi tidak boleh dihapus
     * (demi transparansi); ubah statusnya menjadi "Ditutup".
     */
    public function destroy(Program $program): RedirectResponse
    {
        if ($program->donations()->exists() || $program->distributions()->exists()) {
            return back()->with('error', 'Program sudah memiliki transaksi/penyaluran sehingga tidak dapat dihapus. Ubah statusnya menjadi "Ditutup".');
        }

        $program->delete();

        return redirect()->route('admin.programs.index')->with('success', 'Program berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:150'],
            'summary' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'target_amount' => ['required', 'integer', 'min:100000'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['required', Rule::in(array_keys(Program::STATUSES))],
        ]);
    }
}

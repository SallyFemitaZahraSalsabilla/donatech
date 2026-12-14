<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Beneficiary;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * [ANGGOTA 2] CRUD Penerima Bantuan.
 * Dapat diakses oleh Admin dan Pengelola Penyaluran.
 */
class BeneficiaryController extends Controller
{
    /** READ - tabel penerima + pencarian, filter jenis, filter status, pagination. */
    public function index(Request $request): View
    {
        $beneficiaries = Beneficiary::query()
            ->withCount('distributions')
            ->withSum(['distributions as received_amount' => fn ($q) => $q->where('status', 'disalurkan')], 'amount')
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('name', 'like', '%'.$request->q.'%')
                        ->orWhere('code', 'like', '%'.$request->q.'%')
                        ->orWhere('city', 'like', '%'.$request->q.'%');
                });
            })
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->type))
            ->when($request->filled('active'), fn ($q) => $q->where('is_active', $request->active === '1'))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.beneficiaries.index', compact('beneficiaries'));
    }

    public function create(): View
    {
        return view('admin.beneficiaries.form', ['beneficiary' => new Beneficiary(['is_active' => true, 'type' => 'individu'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $beneficiary = Beneficiary::create($this->validated($request));

        return redirect()->route('admin.beneficiaries.index')
            ->with('success', 'Penerima "'.$beneficiary->name.'" berhasil ditambahkan.');
    }

    /** READ - detail penerima + riwayat bantuan yang diterima. */
    public function show(Beneficiary $beneficiary): View
    {
        return view('admin.beneficiaries.show', [
            'beneficiary' => $beneficiary,
            'distributions' => $beneficiary->distributions()->with('program')->latest('distributed_at')->get(),
        ]);
    }

    public function edit(Beneficiary $beneficiary): View
    {
        return view('admin.beneficiaries.form', compact('beneficiary'));
    }

    public function update(Request $request, Beneficiary $beneficiary): RedirectResponse
    {
        $beneficiary->update($this->validated($request));

        return redirect()->route('admin.beneficiaries.index')->with('success', 'Data penerima berhasil diperbarui.');
    }

    /** DELETE - ditolak jika penerima sudah pernah menerima penyaluran. */
    public function destroy(Beneficiary $beneficiary): RedirectResponse
    {
        if ($beneficiary->distributions()->exists()) {
            return back()->with('error', 'Penerima sudah memiliki riwayat penyaluran sehingga tidak dapat dihapus. Nonaktifkan saja datanya.');
        }

        $beneficiary->delete();

        return redirect()->route('admin.beneficiaries.index')->with('success', 'Data penerima berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', Rule::in(array_keys(Beneficiary::TYPES))],
            'contact_person' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}

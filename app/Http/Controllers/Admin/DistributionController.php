<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Beneficiary;
use App\Models\Distribution;
use App\Models\Donation;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * [ANGGOTA 4] CRUD Penyaluran Bantuan.
 * Dapat diakses oleh Admin dan Pengelola Penyaluran.
 *
 * Aturan transparansi: total penyaluran (direncanakan + disalurkan) sebuah program
 * tidak boleh melebihi dana donasi yang sudah terkumpul pada program tersebut.
 */
class DistributionController extends Controller
{
    /** READ - tabel penyaluran + pencarian, filter program/status, pagination. */
    public function index(Request $request): View
    {
        $distributions = Distribution::query()
            // Eager loading relasi agar nama program/penerima tidak di-query berulang (N+1)
            ->with(['program', 'beneficiary', 'user'])
            // Pencarian berdasarkan kode, keterangan, atau nama penerima
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('code', 'like', '%'.$request->q.'%')
                        ->orWhere('description', 'like', '%'.$request->q.'%')
                        ->orWhereHas('beneficiary', fn ($b) => $b->where('name', 'like', '%'.$request->q.'%'));
                });
            })
            // Filter opsional berdasarkan program dan status penyaluran
            ->when($request->filled('program'), fn ($q) => $q->where('program_id', $request->program))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            // Urutkan dari tanggal penyaluran terbaru, tampilkan 10 data per halaman
            ->latest('distributed_at')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.distributions.index', [
            'distributions' => $distributions,
            'programs' => Program::orderBy('title')->get(['id', 'title']),
        ]);
    }

    /** CREATE (form) - menampilkan form kosong dengan status default "Disalurkan" dan tanggal hari ini. */
    public function create(Request $request): View
    {
        return view('admin.distributions.form', [
            'distribution' => new Distribution([
                'status' => Distribution::STATUS_DONE,
                'distributed_at' => now(),
                'program_id' => $request->integer('program') ?: null,
            ]),
            ...$this->formOptions(),
        ]);
    }

    /** CREATE (simpan) - memvalidasi input lalu menyimpan penyaluran baru. */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        // Mencatat admin yang sedang login sebagai pencatat penyaluran
        $data['user_id'] = $request->user()->id;

        $distribution = Distribution::create($data);

        return redirect()->route('admin.distributions.index')
            ->with('success', 'Penyaluran '.$distribution->code.' berhasil dicatat.');
    }

    /** READ (detail) - menampilkan satu data penyaluran beserta program, penerima, dan pencatatnya. */
    public function show(Distribution $distribution): View
    {
        $distribution->load('program.category', 'beneficiary', 'user');

        return view('admin.distributions.show', compact('distribution'));
    }

    /** UPDATE (form) - menampilkan form yang sudah terisi data penyaluran lama. */
    public function edit(Distribution $distribution): View
    {
        return view('admin.distributions.form', [
            'distribution' => $distribution,
            ...$this->formOptions($distribution),
        ]);
    }

    /** UPDATE (simpan) - memvalidasi ulang lalu memperbarui data penyaluran. */
    public function update(Request $request, Distribution $distribution): RedirectResponse
    {
        $distribution->update($this->validated($request, $distribution));

        return redirect()->route('admin.distributions.index')->with('success', 'Data penyaluran berhasil diperbarui.');
    }

    /** DELETE - menghapus data penyaluran (dana kembali dihitung sebagai dana tersedia). */
    public function destroy(Distribution $distribution): RedirectResponse
    {
        $distribution->delete();

        return redirect()->route('admin.distributions.index')->with('success', 'Data penyaluran berhasil dihapus.');
    }

    /**
     * Data untuk dropdown form + sisa dana tiap program (dipakai sebagai petunjuk di form).
     */
    private function formOptions(?Distribution $current = null): array
    {
        $programs = Program::query()
            ->whereIn('status', ['aktif', 'selesai'])
            ->when($current, fn ($q) => $q->orWhere('id', $current->program_id))
            ->orderBy('title')
            ->get()
            ->map(function (Program $program) use ($current) {
                $program->available = $this->availableFund($program->id, $current?->id);

                return $program;
            });

        $beneficiaries = Beneficiary::query()
            ->where('is_active', true)
            ->when($current, fn ($q) => $q->orWhere('id', $current->beneficiary_id))
            ->orderBy('name')
            ->get();

        return compact('programs', 'beneficiaries');
    }

    /** Dana tersedia = donasi berhasil - seluruh penyaluran (kecuali data yang sedang diedit). */
    private function availableFund(int $programId, ?int $exceptDistributionId = null): int
    {
        // Total donasi berstatus Berhasil pada program ini
        $collected = Donation::where('program_id', $programId)->where('status', Donation::STATUS_PAID)->sum('amount');

        // Total dana yang sudah dialokasikan (direncanakan + disalurkan)
        $allocated = Distribution::where('program_id', $programId)
            ->when($exceptDistributionId, fn ($q) => $q->where('id', '!=', $exceptDistributionId))
            ->sum('amount');

        return (int) ($collected - $allocated);
    }

    /**
     * Validasi input form penyaluran, ditambah aturan transparansi:
     * nominal tidak boleh melebihi dana tersedia pada program yang dipilih.
     */
    private function validated(Request $request, ?Distribution $distribution = null): array
    {
        $data = $request->validate([
            'program_id' => ['required', 'exists:programs,id'],
            'beneficiary_id' => ['required', 'exists:beneficiaries,id'],
            'amount' => ['required', 'integer', 'min:1000'],
            'distributed_at' => ['required', 'date'],
            'status' => ['required', Rule::in(array_keys(Distribution::STATUSES))],
            'description' => ['required', 'string', 'max:500'],
        ]);

        $available = $this->availableFund((int) $data['program_id'], $distribution?->id);

        // Tolak penyaluran jika nominal lebih besar dari dana tersedia
        if ($data['amount'] > $available) {
            throw ValidationException::withMessages([
                'amount' => 'Nominal melebihi dana tersedia pada program ini ('.rupiah(max(0, $available)).').',
            ]);
        }

        return $data;
    }
}

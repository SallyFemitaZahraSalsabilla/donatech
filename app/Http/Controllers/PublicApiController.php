<?php

namespace App\Http\Controllers;

use App\Models\Distribution;
use App\Models\Donation;
use App\Models\Program;
use Illuminate\Http\JsonResponse;

/**
 * REST API publik (read-only) untuk data transparansi dana.
 * Contoh: GET /api/programs, GET /api/programs/{slug}, GET /api/transparansi
 */
class PublicApiController extends Controller
{
    public function programs(): JsonResponse
    {
        $programs = Program::with('category')->withFunds()
            ->whereIn('status', ['aktif', 'selesai'])
            ->latest('start_date')
            ->get()
            ->map(fn (Program $p) => $this->programResource($p));

        return response()->json(['data' => $programs]);
    }

    public function program(Program $program): JsonResponse
    {
        abort_if($program->status === 'draft', 404);

        $program->load('category');

        return response()->json([
            'data' => [
                ...$this->programResource($program),
                'distributions' => $program->distributions()->with('beneficiary')
                    ->where('status', Distribution::STATUS_DONE)
                    ->latest('distributed_at')
                    ->get()
                    ->map(fn (Distribution $d) => [
                        'code' => $d->code,
                        'beneficiary' => $d->beneficiary->name,
                        'amount' => $d->amount,
                        'date' => $d->distributed_at->toDateString(),
                        'description' => $d->description,
                    ]),
            ],
        ]);
    }

    public function transparency(): JsonResponse
    {
        $collected = (int) Donation::where('status', Donation::STATUS_PAID)->sum('amount');
        $distributed = (int) Distribution::where('status', Distribution::STATUS_DONE)->sum('amount');

        return response()->json([
            'data' => [
                'total_collected' => $collected,
                'total_distributed' => $distributed,
                'balance' => $collected - $distributed,
                'paid_transactions' => Donation::where('status', Donation::STATUS_PAID)->count(),
                'generated_at' => now()->toIso8601String(),
            ],
        ]);
    }

    private function programResource(Program $p): array
    {
        return [
            'code' => $p->code,
            'slug' => $p->slug,
            'title' => $p->title,
            'category' => $p->category->name,
            'status' => $p->status,
            'target_amount' => $p->target_amount,
            'collected_amount' => $p->collected(),
            'distributed_amount' => $p->distributed(),
            'balance' => $p->balance(),
            'progress_percent' => $p->progress(),
            'end_date' => $p->end_date?->toDateString(),
            'url' => route('programs.show', $p->slug),
        ];
    }
}

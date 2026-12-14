<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Webhook dari Midtrans: POST /api/midtrans/notification
 * Status transaksi diperbarui otomatis tanpa campur tangan admin.
 */
class MidtransNotificationController extends Controller
{
    public function __invoke(Request $request, MidtransService $midtrans): JsonResponse
    {
        $payload = $request->all();

        if (! $midtrans->verifySignature($payload)) {
            Log::warning('Midtrans: signature tidak valid', ['order_id' => $payload['order_id'] ?? null]);

            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $donation = Donation::where('order_id', $payload['order_id'] ?? '')->first();

        if (! $donation) {
            // Balas 200 agar Midtrans tidak terus mengirim ulang notifikasi untuk order yang tidak dikenal.
            return response()->json(['message' => 'Order not found'], 200);
        }

        // Pastikan nominal sesuai dengan yang tercatat.
        if ((int) round((float) ($payload['gross_amount'] ?? 0)) !== (int) $donation->amount) {
            Log::warning('Midtrans: nominal tidak cocok', ['order_id' => $donation->order_id]);

            return response()->json(['message' => 'Amount mismatch'], 422);
        }

        $midtrans->applyStatus($donation, $payload);

        return response()->json(['message' => 'OK']);
    }
}

<?php

namespace App\Modules\Payments\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\TransactionOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CallbackController extends Controller
{
    public function handle(Request $request, MidtransController $midtrans): JsonResponse
    {
        $notification = $request->all();
        if (! $midtrans->verifyNotification($notification)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $transaction = TransactionOrder::where('transaction_id', $notification['order_id'])->first();
        if (! $transaction || (int) round((float) $notification['gross_amount']) !== (int) $transaction->total) {
            return response()->json(['message' => 'Transaction not found or amount mismatch'], 404);
        }

        $status = $notification['transaction_status'];
        $fraudStatus = $notification['fraud_status'] ?? null;
        $paymentType = $notification['payment_type'] ?? 'Midtrans';

        try {
            DB::transaction(function () use ($transaction, $status, $fraudStatus, $paymentType) {
                $transaction = TransactionOrder::whereKey($transaction->id)->lockForUpdate()->first();

                if ($transaction->status === 'PAID') {
                    return;
                }

                if (in_array($status, ['capture', 'settlement'], true) && ($fraudStatus === null || $fraudStatus === 'accept')) {
                    $transaction->update([
                        'status' => 'PAID',
                        'delivery_status' => 'dikemas',
                        'paid_at' => now(),
                        'payment_method' => $paymentType,
                    ]);

                    foreach ($transaction->order as $order) {
                        $order->product()?->update(['status' => 'sold']);
                    }
                } elseif ($status === 'expire') {
                    $transaction->update(['status' => 'EXPIRED']);
                } elseif (in_array($status, ['deny', 'cancel'], true)) {
                    $transaction->update(['status' => 'FAILED']);
                }
            });
        } catch (\Throwable $exception) {
            Log::error('Midtrans notification processing failed.', ['exception' => $exception]);

            return response()->json(['message' => 'Notification processing failed'], 500);
        }

        return response()->json(['message' => 'Notification processed']);
    }
}

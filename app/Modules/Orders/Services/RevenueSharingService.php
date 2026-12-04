<?php

namespace App\Modules\Orders\Services;

use App\Models\TransactionOrder;
use App\Models\UserStore;
use Illuminate\Support\Facades\DB;

class RevenueSharingService
{
    public function process(TransactionOrder $transaction): void
    {
        if ($transaction->delivery_status !== 'selesai') {
            return;
        }

        DB::transaction(function () use ($transaction) {
            $store = UserStore::find($transaction->user_store_id);
            if (!$store) return;

            // Logika: Seller Amount = Total - Biaya Admin - Biaya Transaksi
            // Asumsi: biaya_admin dan biaya_transaction sudah ada di tabel
            $total = (float) $transaction->total;
            $adminFee = (float) $transaction->biaya_admin;
            $transactionFee = (float) $transaction->biaya_transaction;
            
            $sellerAmount = $total - $adminFee - $transactionFee;

            // Update saldo toko
            $store->increment('balance', $sellerAmount);

            // Log pencatatan bisa ditambahkan di sini (Opsional: buat tabel logs)
        });
    }
}

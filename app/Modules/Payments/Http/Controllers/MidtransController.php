<?php

namespace App\Modules\Payments\Http\Controllers;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class MidtransController
{
    public function createTransaction(string $orderId, int $amount, array $customer, array $items, string $finishUrl): array
    {
        $response = $this->client()
            ->withHeaders(['X-Override-Notification' => route('midtrans.notification')])
            ->post('/snap/v1/transactions', [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => $amount,
                ],
                'item_details' => $items,
                'customer_details' => [
                    'first_name' => $customer['name'],
                    'email' => $customer['email'],
                    'phone' => $customer['phone'],
                ],
                'callbacks' => ['finish' => $finishUrl],
            ]);

        $response->throw();

        $data = $response->json();
        if (empty($data['token']) || empty($data['redirect_url'])) {
            throw new RuntimeException('Midtrans tidak mengembalikan URL pembayaran.');
        }

        return $data;
    }

    public function transactionStatus(string $orderId): ?object
    {
        $response = $this->client()->get('/v2/'.rawurlencode($orderId).'/status');

        if ($response->status() === 404) {
            return null;
        }

        $response->throw();

        return (object) $response->json();
    }

    public function verifyNotification(array $notification): bool
    {
        $serverKey = config('midtrans.server_key');
        if (! $serverKey || empty($notification['order_id']) || empty($notification['status_code']) || empty($notification['transaction_status']) || ! isset($notification['gross_amount'], $notification['signature_key'])) {
            return false;
        }

        $expectedSignature = hash('sha512',
            $notification['order_id'].$notification['status_code'].$notification['gross_amount'].$serverKey,
        );

        return hash_equals($expectedSignature, (string) $notification['signature_key']);
    }

    private function client()
    {
        $serverKey = config('midtrans.server_key');
        if (! $serverKey) {
            throw new RuntimeException('MIDTRANS_SERVER_KEY belum dikonfigurasi.');
        }

        return Http::baseUrl(config('midtrans.base_url'))
            ->withBasicAuth($serverKey, '')
            ->acceptJson()
            ->asJson()
            ->timeout(15);
    }
}

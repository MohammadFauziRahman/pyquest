<?php

namespace App\Services;

use App\Models\Subscription;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use UnexpectedValueException;

class MidtransGateway
{
    public function isConfigured(): bool
    {
        return filled(config('services.midtrans.server_key'))
            && filled(config('services.midtrans.client_key'));
    }

    /**
     * @return array{token: string, redirect_url: string}
     *
     * @throws ConnectionException
     * @throws RequestException
     */
    public function createSnapTransaction(Subscription $subscription): array
    {
        $user = $subscription->user;
        $nameParts = preg_split('/\s+/', trim($user->name), 2) ?: [];
        $paymentMethod = match ($subscription->payment_method) {
            'qris' => 'gopay',
            'e-wallet' => 'gopay',
            'virtual-account' => 'bca_va',
            default => throw new UnexpectedValueException('Unsupported Midtrans payment method.'),
        };

        $response = Http::acceptJson()
            ->withBasicAuth((string) config('services.midtrans.server_key'), '')
            ->timeout(20)
            ->post(rtrim((string) config('services.midtrans.snap_base_url'), '/').'/snap/v1/transactions', [
                'transaction_details' => [
                    'order_id' => $subscription->invoice_number,
                    'gross_amount' => $subscription->amount,
                ],
                'item_details' => [[
                    'id' => 'subscription-'.$subscription->id,
                    'price' => $subscription->amount,
                    'quantity' => 1,
                    'name' => 'Paket '.ucfirst($subscription->plan).' '.($subscription->billing_cycle === 'yearly' ? 'Tahunan' : 'Bulanan'),
                ]],
                'customer_details' => [
                    'first_name' => $nameParts[0] ?? $user->name,
                    'last_name' => $nameParts[1] ?? '',
                    'email' => $user->email,
                ],
                'enabled_payments' => [$paymentMethod],
            ]);

        $data = $response->throw()->json();

        if (! is_array($data) || ! is_string($data['token'] ?? null) || ! is_string($data['redirect_url'] ?? null)) {
            throw new UnexpectedValueException('Midtrans returned an invalid Snap transaction response.');
        }

        return [
            'token' => $data['token'],
            'redirect_url' => $data['redirect_url'],
        ];
    }

    /**
     * @return array<string, mixed>
     *
     * @throws ConnectionException
     * @throws RequestException
     */
    public function getTransactionStatus(string $orderId): array
    {
        $response = Http::acceptJson()
            ->withBasicAuth((string) config('services.midtrans.server_key'), '')
            ->timeout(15)
            ->get(rtrim((string) config('services.midtrans.api_base_url'), '/').'/v2/'.rawurlencode($orderId).'/status');

        $data = $response->throw()->json();

        if (! is_array($data)) {
            throw new UnexpectedValueException('Midtrans returned an invalid transaction status response.');
        }

        return $data;
    }

    public function snapJsUrl(): string
    {
        return rtrim((string) config('services.midtrans.snap_base_url'), '/').'/snap/snap.js';
    }
}

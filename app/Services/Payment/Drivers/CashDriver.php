<?php

namespace App\Services\Payment\Drivers;

use App\Models\Transaction;
use App\Services\Payment\Contracts\PaymentProviderInterface;

class CashDriver implements PaymentProviderInterface
{
    public function __construct(
        protected array $config = []
    ) {}

    public function createTransaction(Transaction $transaction, array $params = []): array
    {
        return [
            'status' => 'PAID',
            'provider_reference' => 'CASH-' . strtoupper($transaction->transaction_number),
            'paid_at' => now()->toDateTimeString(),
            'instructions' => [
                'type' => 'CASH',
                'title' => 'Donasi Tunai / Offline',
                'note' => 'Donasi telah diterima secara tunai dan telah diverifikasi lunas oleh kasir/petugas.',
            ],
            'payload' => [
                'received_by' => $params['received_by'] ?? 'Admin/Kasir Offline',
            ],
        ];
    }

    public function checkStatus(Transaction $transaction): string
    {
        return 'PAID';
    }

    public function handleCallback(array $payload, array $headers = []): array
    {
        return [
            'status' => 'PAID',
            'transaction_number' => $payload['transaction_number'] ?? null,
            'provider_reference' => $payload['provider_reference'] ?? null,
            'paid_at' => now()->toDateTimeString(),
        ];
    }
}

<?php

namespace App\Services\Zis;

use App\Models\Masjid;
use App\Models\PaymentMethod;
use App\Models\Transaction;
use App\Models\User;
use App\Models\ZisTransaction;
use App\Repositories\Zis\ZisTransactionRepository;
use App\Services\AuditLogService;
use App\Services\Payment\PaymentGatewayManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ZisTransactionService
{
    public function __construct(
        private readonly ZisTransactionRepository $transactions,
        private readonly PaymentGatewayManager $paymentGateway,
    ) {}

    private function generateUniqueReceiptNo(): string
    {
        do {
            $receiptNo = sprintf(
                'ZIS-%s-%s',
                now()->format('Ymd'),
                strtoupper(Str::random(5))
            );
        } while (ZisTransaction::where('receipt_no', $receiptNo)->exists());

        return $receiptNo;
    }

    /**
     * Resolve payment provider & reference via CashDriver / active non-cash driver.
     *
     * @return array{provider: string, paymentStatus: string, providerReference: string}
     */
    private function resolvePaymentDriverResult(
        string $receiptNo,
        Masjid $masjid,
        array $validated,
        int $totalUang,
        string $amilName
    ): array {
        $paymentMethodName = $validated['paymentMethod'];
        $providerCode = 'CASH_OFFLINE';
        $methodCode = 'cash_manual';

        if ($paymentMethodName === 'QRIS') {
            $method = PaymentMethod::with('provider')
                ->where('is_active', true)
                ->where('code', 'like', 'qris%')
                ->first();

            if ($method && $method->provider && $method->provider->is_active) {
                $providerCode = $method->provider->id;
                $methodCode = $method->code;
            }
        } elseif ($paymentMethodName === 'Transfer') {
            $method = PaymentMethod::with('provider')
                ->where('is_active', true)
                ->where(function ($q) {
                    $q->where('code', 'bca_moota')
                        ->orWhere('code', 'like', 'bca_va%');
                })
                ->first();

            if ($method && $method->provider && $method->provider->is_active) {
                $providerCode = $method->provider->id;
                $methodCode = $method->code;
            }
        }

        $paymentTx = new Transaction([
            'transaction_number' => $receiptNo,
            'donor_name' => trim($validated['muzakkiName']),
            'donor_email' => null,
            'donor_phone' => trim((string) ($validated['phone'] ?? '')) ?: null,
            'amount' => $totalUang,
            'total_amount' => $totalUang,
        ]);

        try {
            $driver = $this->paymentGateway->driver($providerCode);
            $result = $driver->createTransaction($paymentTx, [
                'received_by' => $amilName,
                'method_code' => $methodCode,
                'masjid_id' => $masjid->id,
            ]);

            return [
                'provider' => $providerCode,
                'paymentStatus' => $result['status'] ?? 'PAID',
                'providerReference' => $result['provider_reference'] ?? ('CASH-' . $receiptNo),
            ];
        } catch (\Throwable) {
            $cashResult = $this->paymentGateway->driver('CASH_OFFLINE')->createTransaction($paymentTx, [
                'received_by' => $amilName,
            ]);

            return [
                'provider' => 'CASH_OFFLINE',
                'paymentStatus' => $cashResult['status'] ?? 'PAID',
                'providerReference' => $cashResult['provider_reference'] ?? ('CASH-' . $receiptNo),
            ];
        }
    }

    /**
     * Normalize either multi-item `items[]` or legacy single-item payload into computed item rows.
     *
     * @return array<int, array{category: string, jiwa_count: int, unit_rate: int, beras_rate_kg: float, amount_uang: int, amount_beras_kg: float}>
     */
    private function buildComputedItems(Masjid $masjid, array $validated): array
    {
        $uangPerJiwa = (int) ($masjid->fitrah_uang_per_jiwa ?: Masjid::DEFAULT_FITRAH_UANG_PER_JIWA);
        $berasPerJiwa = (float) ($masjid->fitrah_beras_kg_per_jiwa ?: Masjid::DEFAULT_FITRAH_BERAS_KG_PER_JIWA);
        $fidyahPerHari = (int) ($masjid->fidyah_per_hari ?: Masjid::DEFAULT_FIDYAH_PER_HARI);

        $rawItems = $validated['items'] ?? null;

        if (! is_array($rawItems) || count($rawItems) === 0) {
            $category = $validated['category'];
            $rawItems = [[
                'category' => $category,
                'jiwaCount' => $validated['jiwaCount'] ?? 0,
                'amountUang' => $category === 'infak_sedekah'
                    ? ($validated['infakAmount'] ?? 0)
                    : ($validated['zakatUangAmount'] ?? 0),
                'fidyahRate' => $validated['fidyahRate'] ?? $fidyahPerHari,
            ]];

            $optionalInfak = max(0, (int) ($validated['infakAmount'] ?? 0));
            if ($category !== 'infak_sedekah' && $optionalInfak > 0) {
                $rawItems[] = [
                    'category' => 'infak_sedekah',
                    'jiwaCount' => 0,
                    'amountUang' => $optionalInfak,
                ];
            }
        }

        $computed = [];

        foreach ($rawItems as $raw) {
            $cat = $raw['category'];
            $jiwa = max(0, (int) ($raw['jiwaCount'] ?? 0));
            $unitRate = 0;
            $berasRate = 0.0;
            $amountUang = 0;
            $amountBeras = 0.0;

            if ($cat === 'fitrah_uang') {
                $jiwa = max(1, $jiwa);
                $unitRate = $uangPerJiwa;
                $amountUang = $jiwa * $uangPerJiwa;
            } elseif ($cat === 'fitrah_beras') {
                $jiwa = max(1, $jiwa);
                $berasRate = $berasPerJiwa;
                $amountBeras = round($jiwa * $berasPerJiwa, 2);
            } elseif ($cat === 'fidyah') {
                $jiwa = max(1, $jiwa);
                $unitRate = max(0, (int) ($raw['fidyahRate'] ?? $fidyahPerHari));
                $amountUang = $jiwa * $unitRate;
            } elseif ($cat === 'zakat_maal' || $cat === 'infak_sedekah') {
                $jiwa = 0;
                $amountUang = max(0, (int) ($raw['amountUang'] ?? 0));
            }

            if ($amountUang <= 0 && $amountBeras <= 0) {
                continue;
            }

            $computed[] = [
                'category' => $cat,
                'jiwa_count' => $jiwa,
                'unit_rate' => $unitRate,
                'beras_rate_kg' => $berasRate,
                'amount_uang' => $amountUang,
                'amount_beras_kg' => $amountBeras,
            ];
        }

        return $computed;
    }

    public function recordTransaction(Masjid $masjid, array $validated, ?User $actor): ZisTransaction
    {
        $items = $this->buildComputedItems($masjid, $validated);

        $zakatUangAmount = 0;
        $zakatBerasKg = 0.0;
        $infakAmount = 0;
        $fitrahJiwaCount = 0;
        $fidyahDaysCount = 0;

        foreach ($items as $item) {
            if ($item['category'] === 'infak_sedekah') {
                $infakAmount += $item['amount_uang'];
            } else {
                $zakatUangAmount += $item['amount_uang'];
                $zakatBerasKg = round($zakatBerasKg + $item['amount_beras_kg'], 2);
            }

            if (in_array($item['category'], ['fitrah_uang', 'fitrah_beras'], true)) {
                $fitrahJiwaCount += $item['jiwa_count'];
            } elseif ($item['category'] === 'fidyah') {
                $fidyahDaysCount += $item['jiwa_count'];
            }
        }

        $totalUang = $zakatUangAmount + $infakAmount;
        if (count($items) === 0 || ($totalUang <= 0 && $zakatBerasKg <= 0)) {
            throw ValidationException::withMessages([
                'totalUang' => 'Nominal atau jumlah beras tidak boleh nol.',
            ]);
        }

        $uniqueCategories = array_values(array_unique(array_column($items, 'category')));
        $headerCategory = count($uniqueCategories) === 1 ? $uniqueCategories[0] : 'multi_item';
        $headerJiwa = $fitrahJiwaCount > 0 ? $fitrahJiwaCount : $fidyahDaysCount;

        $receiptNo = $this->generateUniqueReceiptNo();
        $amilName = $actor?->name ?? $masjid->amil_name;
        $driverResult = $this->resolvePaymentDriverResult(
            $receiptNo,
            $masjid,
            $validated,
            $totalUang,
            $amilName
        );

        $transaction = DB::transaction(function () use (
            $masjid,
            $actor,
            $receiptNo,
            $validated,
            $headerCategory,
            $headerJiwa,
            $zakatUangAmount,
            $zakatBerasKg,
            $infakAmount,
            $totalUang,
            $amilName,
            $items
        ) {
            $tx = $this->transactions->create([
                'masjid_id' => $masjid->id,
                'amil_user_id' => $actor?->id,
                'receipt_no' => $receiptNo,
                'muzakki_name' => trim($validated['muzakkiName']),
                'phone' => trim((string) ($validated['phone'] ?? '')) ?: null,
                'category' => $headerCategory,
                'jiwa_count' => $headerJiwa,
                'zakat_uang_amount' => $zakatUangAmount,
                'zakat_beras_kg' => $zakatBerasKg,
                'infak_amount' => $infakAmount,
                'total_uang' => $totalUang,
                'payment_method' => $validated['paymentMethod'],
                'status' => 'LUNAS',
                'amil_name' => $amilName,
            ]);

            foreach ($items as $item) {
                $this->transactions->createItem([
                    'zis_transaction_id' => $tx->id,
                    'masjid_id' => $masjid->id,
                    ...$item,
                ]);
            }

            return $tx->load('items');
        });

        AuditLogService::log(
            'create',
            'zis_mobile',
            "Penerimaan ZIS {$transaction->receipt_no} untuk {$masjid->name}",
            null,
            [
                'masjid_id' => $masjid->id,
                'transaction_id' => $transaction->id,
                'receipt_no' => $transaction->receipt_no,
                'category' => $transaction->category,
                'items_count' => count($items),
                'jiwa_count' => $transaction->jiwa_count,
                'total_uang' => $transaction->total_uang,
                'zakat_beras_kg' => $transaction->zakat_beras_kg,
                'payment_method' => $transaction->payment_method,
                'payment_provider' => $driverResult['provider'],
                'payment_status' => 'PAID',
                'provider_reference' => $driverResult['providerReference'],
            ]
        );

        return $transaction;
    }

    public function reprintTransaction(Masjid $activeMasjid, ZisTransaction $transaction): void
    {
        if ($transaction->masjid_id !== $activeMasjid->id) {
            abort(403, 'Transaksi bukan milik masjid aktif.');
        }

        AuditLogService::log(
            'reprint',
            'zis_mobile',
            "Cetak ulang struk {$transaction->receipt_no} pada {$activeMasjid->name}",
            null,
            [
                'masjid_id' => $activeMasjid->id,
                'transaction_id' => $transaction->id,
                'receipt_no' => $transaction->receipt_no,
            ]
        );
    }
}

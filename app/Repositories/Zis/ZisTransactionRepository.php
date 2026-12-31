<?php

namespace App\Repositories\Zis;

use App\Models\ZisTransaction;
use App\Models\ZisTransactionItem;
use Illuminate\Support\Collection;

class ZisTransactionRepository
{
    /**
     * @return Collection<int, ZisTransaction>
     */
    public function recentForMasjid(string $masjidId, int $limit = 3): Collection
    {
        return ZisTransaction::with('items')
            ->forMasjid($masjidId)
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * @return Collection<int, ZisTransaction>
     */
    public function listForMasjid(
        string $masjidId,
        string $query = '',
        string $category = 'all',
        int $limit = 100
    ): Collection {
        $txQuery = ZisTransaction::with('items')
            ->forMasjid($masjidId)
            ->latest();

        if ($category !== '' && $category !== 'all') {
            $txQuery->where(function ($q) use ($category) {
                $q->where('category', $category)
                    ->orWhereHas('items', fn ($iq) => $iq->where('category', $category));
            });
        }

        if ($query !== '') {
            $txQuery->where(function ($q) use ($query) {
                $q->where('muzakki_name', 'like', "%{$query}%")
                    ->orWhere('receipt_no', 'like', "%{$query}%");
            });
        }

        return $txQuery->limit($limit)->get();
    }

    public function create(array $attributes): ZisTransaction
    {
        return ZisTransaction::create($attributes);
    }

    public function createItem(array $attributes): ZisTransactionItem
    {
        return ZisTransactionItem::create($attributes);
    }

    public function aggregateSummary(string $masjidId, bool $todayOnly = false): array
    {
        $txBase = ZisTransaction::forMasjid($masjidId);
        if ($todayOnly) {
            $txBase->today();
        }

        $legacyBase = (clone $txBase)->doesntHave('items');

        $itemBase = ZisTransactionItem::forMasjid($masjidId);
        if ($todayOnly) {
            $itemBase->whereHas('transaction', fn ($q) => $q->today());
        }

        $fitrahUang = (int) (clone $itemBase)->where('category', 'fitrah_uang')->sum('amount_uang')
            + (int) (clone $legacyBase)->where('category', 'fitrah_uang')->sum('zakat_uang_amount');

        $fitrahJiwa = (int) (clone $itemBase)->whereIn('category', ['fitrah_uang', 'fitrah_beras'])->sum('jiwa_count')
            + (int) (clone $legacyBase)->whereIn('category', ['fitrah_uang', 'fitrah_beras'])->sum('jiwa_count');

        $fitrahBerasKg = (float) (clone $itemBase)->sum('amount_beras_kg')
            + (float) (clone $legacyBase)->sum('zakat_beras_kg');

        $infakSedekah = (int) (clone $itemBase)->where('category', 'infak_sedekah')->sum('amount_uang')
            + (int) (clone $legacyBase)->sum('infak_amount');

        $txCount = (int) (clone $txBase)->count();

        return [
            'fitrahUang' => $fitrahUang,
            'fitrahJiwa' => $fitrahJiwa,
            'fitrahBerasKg' => $fitrahBerasKg,
            'infakSedekah' => $infakSedekah,
            'txCount' => $txCount,
        ];
    }
}

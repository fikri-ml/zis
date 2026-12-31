<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ZisTransaction extends Model
{
    use HasFactory, HasUlids;

    protected $fillable = [
        'masjid_id',
        'amil_user_id',
        'receipt_no',
        'muzakki_name',
        'phone',
        'category',
        'jiwa_count',
        'zakat_uang_amount',
        'zakat_beras_kg',
        'infak_amount',
        'total_uang',
        'payment_method',
        'status',
        'amil_name',
    ];

    protected function casts(): array
    {
        return [
            'jiwa_count' => 'integer',
            'zakat_uang_amount' => 'integer',
            'zakat_beras_kg' => 'float',
            'infak_amount' => 'integer',
            'total_uang' => 'integer',
        ];
    }

    public function masjid(): BelongsTo
    {
        return $this->belongsTo(Masjid::class, 'masjid_id');
    }

    public function amilUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'amil_user_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ZisTransactionItem::class, 'zis_transaction_id');
    }

    public function scopeForMasjid(Builder $query, string $masjidId): Builder
    {
        return $query->where('masjid_id', $masjidId);
    }

    public function scopeToday(Builder $query): Builder
    {
        return $query->whereDate('created_at', now()->toDateString());
    }

    public function toFrontendArray(): array
    {
        $items = $this->relationLoaded('items') ? $this->items : $this->items()->get();

        if ($items->isEmpty()) {
            $synthesized = [];
            if ((int) $this->zakat_uang_amount > 0) {
                $synthesized[] = [
                    'id' => $this->id . '-zakat-uang',
                    'category' => $this->category === 'multi_item' ? 'fitrah_uang' : $this->category,
                    'jiwaCount' => (int) $this->jiwa_count,
                    'unitRate' => 0,
                    'berasRateKg' => 0.0,
                    'amountUang' => (int) $this->zakat_uang_amount,
                    'amountBerasKg' => 0.0,
                ];
            }
            if ((float) $this->zakat_beras_kg > 0) {
                $synthesized[] = [
                    'id' => $this->id . '-zakat-beras',
                    'category' => 'fitrah_beras',
                    'jiwaCount' => (int) $this->jiwa_count,
                    'unitRate' => 0,
                    'berasRateKg' => 0.0,
                    'amountUang' => 0,
                    'amountBerasKg' => (float) $this->zakat_beras_kg,
                ];
            }
            if ((int) $this->infak_amount > 0) {
                $synthesized[] = [
                    'id' => $this->id . '-infak',
                    'category' => 'infak_sedekah',
                    'jiwaCount' => 0,
                    'unitRate' => 0,
                    'berasRateKg' => 0.0,
                    'amountUang' => (int) $this->infak_amount,
                    'amountBerasKg' => 0.0,
                ];
            }
            $itemsArray = $synthesized;
        } else {
            $itemsArray = $items->map(fn (ZisTransactionItem $item) => $item->toFrontendArray())->values()->all();
        }

        return [
            'id' => $this->id,
            'receiptNo' => $this->receipt_no,
            'masjidId' => $this->masjid_id,
            'muzakkiName' => $this->muzakki_name,
            'phone' => $this->phone ?: '-',
            'category' => $this->category,
            'jiwaCount' => (int) $this->jiwa_count,
            'zakatUangAmount' => (int) $this->zakat_uang_amount,
            'zakatBerasKg' => (float) $this->zakat_beras_kg,
            'infakAmount' => (int) $this->infak_amount,
            'totalUang' => (int) $this->total_uang,
            'paymentMethod' => $this->payment_method,
            'status' => $this->status,
            'paymentStatus' => $this->status === 'LUNAS' ? 'PAID' : $this->status,
            'items' => $itemsArray,
            'createdAt' => $this->created_at?->toIso8601String() ?? now()->toIso8601String(),
            'amilName' => $this->amil_name,
        ];
    }
}

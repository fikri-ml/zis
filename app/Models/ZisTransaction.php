<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

    public function scopeForMasjid(Builder $query, string $masjidId): Builder
    {
        return $query->where('masjid_id', $masjidId);
    }

    public function toFrontendArray(): array
    {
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
            'createdAt' => $this->created_at?->toIso8601String() ?? now()->toIso8601String(),
            'amilName' => $this->amil_name,
        ];
    }
}

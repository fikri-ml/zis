<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ZisTransactionItem extends Model
{
    use HasFactory, HasUlids;

    protected $fillable = [
        'zis_transaction_id',
        'masjid_id',
        'category',
        'jiwa_count',
        'unit_rate',
        'beras_rate_kg',
        'amount_uang',
        'amount_beras_kg',
    ];

    protected function casts(): array
    {
        return [
            'jiwa_count' => 'integer',
            'unit_rate' => 'integer',
            'beras_rate_kg' => 'float',
            'amount_uang' => 'integer',
            'amount_beras_kg' => 'float',
        ];
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(ZisTransaction::class, 'zis_transaction_id');
    }

    public function masjid(): BelongsTo
    {
        return $this->belongsTo(Masjid::class, 'masjid_id');
    }

    public function scopeForMasjid(Builder $query, string $masjidId): Builder
    {
        return $query->where('masjid_id', $masjidId);
    }

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->id,
            'category' => $this->category,
            'jiwaCount' => (int) $this->jiwa_count,
            'unitRate' => (int) $this->unit_rate,
            'berasRateKg' => (float) $this->beras_rate_kg,
            'amountUang' => (int) $this->amount_uang,
            'amountBerasKg' => (float) $this->amount_beras_kg,
        ];
    }
}

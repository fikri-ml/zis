<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Masjid extends Model
{
    use HasFactory, HasUlids;

    public const DEFAULT_FITRAH_UANG_PER_JIWA = 45000;

    public const DEFAULT_FITRAH_BERAS_KG_PER_JIWA = 2.5;

    public const DEFAULT_FIDYAH_PER_HARI = 45000;

    protected $fillable = [
        'code',
        'name',
        'city',
        'address',
        'hijri_year',
        'posko_label',
        'amil_name',
        'fitrah_uang_per_jiwa',
        'fitrah_beras_kg_per_jiwa',
        'fidyah_per_hari',
        'receipt_header_title',
        'receipt_header_subtitle',
        'receipt_footer_dua',
        'receipt_footer_note',
        'printer_connected',
        'printer_device_name',
        'printer_paper_width_mm',
        'mustahik_target_kk',
        'mustahik_terverifikasi_kk',
        'mustahik_tersalurkan_kk',
        'mustahik_alokasi_beras_kg',
        'mustahik_alokasi_dana_rp',
        'mustahik_prioritas_asnaf',
    ];

    protected function casts(): array
    {
        return [
            'fitrah_uang_per_jiwa' => 'integer',
            'fitrah_beras_kg_per_jiwa' => 'float',
            'fidyah_per_hari' => 'integer',
            'printer_connected' => 'boolean',
            'printer_paper_width_mm' => 'integer',
            'mustahik_target_kk' => 'integer',
            'mustahik_terverifikasi_kk' => 'integer',
            'mustahik_tersalurkan_kk' => 'integer',
            'mustahik_alokasi_beras_kg' => 'float',
            'mustahik_alokasi_dana_rp' => 'integer',
        ];
    }

    public function zisTransactions(): HasMany
    {
        return $this->hasMany(ZisTransaction::class, 'masjid_id');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'masjid_user', 'masjid_id', 'user_id')
            ->withTimestamps();
    }

    public function ratesArray(): array
    {
        return [
            'fitrahUangPerJiwa' => (int) ($this->fitrah_uang_per_jiwa ?: self::DEFAULT_FITRAH_UANG_PER_JIWA),
            'fitrahBerasKgPerJiwa' => (float) ($this->fitrah_beras_kg_per_jiwa ?: self::DEFAULT_FITRAH_BERAS_KG_PER_JIWA),
            'fidyahPerHari' => (int) ($this->fidyah_per_hari ?: self::DEFAULT_FIDYAH_PER_HARI),
            'receiptConfig' => [
                'headerTitle' => $this->receipt_header_title,
                'headerSubtitle' => $this->receipt_header_subtitle ?: "{$this->name} · {$this->city}",
                'footerDua' => $this->receipt_footer_dua ?: "Ajarakallahu fima a'thaita wa baraka laka fima abqaita wa ja'alahu laka thahuran.",
                'footerNote' => $this->receipt_footer_note,
            ],
        ];
    }

    public function printerConfigArray(): array
    {
        return [
            'connected' => (bool) $this->printer_connected,
            'deviceName' => $this->printer_device_name,
            'paperWidthMm' => (int) $this->printer_paper_width_mm,
        ];
    }

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'city' => $this->city,
            'address' => $this->address,
            'hijriYear' => $this->hijri_year,
            'poskoLabel' => $this->posko_label,
            'amilName' => $this->amil_name,
            'tariff' => [
                'fitrahUangPerJiwa' => (int) $this->fitrah_uang_per_jiwa,
                'fitrahBerasKgPerJiwa' => (float) $this->fitrah_beras_kg_per_jiwa,
                'fidyahPerHari' => (int) $this->fidyah_per_hari,
            ],
            'printer' => [
                'connected' => (bool) $this->printer_connected,
                'deviceName' => $this->printer_device_name,
                'paperWidthMm' => (int) $this->printer_paper_width_mm,
            ],
            'mustahikTarget' => [
                'targetKK' => (int) $this->mustahik_target_kk,
                'terverifikasiKK' => (int) $this->mustahik_terverifikasi_kk,
                'tersalurkanKK' => (int) $this->mustahik_tersalurkan_kk,
                'alokasiBerasKg' => (float) $this->mustahik_alokasi_beras_kg,
                'alokasiDanaRp' => (int) $this->mustahik_alokasi_dana_rp,
                'prioritasAsnaf' => $this->mustahik_prioritas_asnaf,
            ],
            'receiptConfig' => [
                'headerTitle' => $this->receipt_header_title,
                'headerSubtitle' => $this->receipt_header_subtitle ?: "{$this->name} · {$this->city}",
                'footerDua' => $this->receipt_footer_dua ?: "Ajarakallahu fima a'thaita wa baraka laka fima abqaita wa ja'alahu laka thahuran.",
                'footerNote' => $this->receipt_footer_note,
            ],
        ];
    }
}

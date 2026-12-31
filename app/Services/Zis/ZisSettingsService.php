<?php

namespace App\Services\Zis;

use App\Models\Masjid;
use App\Repositories\Zis\ZisMasjidRepository;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class ZisSettingsService
{
    public function __construct(
        private readonly ZisMasjidRepository $masjids,
    ) {}

    public function updateRates(Masjid $masjid, array $validated): Masjid
    {
        $before = [
            'masjid_id' => $masjid->id,
            'fitrah_uang_per_jiwa' => $masjid->fitrah_uang_per_jiwa,
            'fitrah_beras_kg_per_jiwa' => $masjid->fitrah_beras_kg_per_jiwa,
            'fidyah_per_hari' => $masjid->fidyah_per_hari,
        ];

        $attributes = [
            'fitrah_uang_per_jiwa' => (int) $validated['fitrahUangPerJiwa'],
            'fitrah_beras_kg_per_jiwa' => round((float) $validated['fitrahBerasKgPerJiwa'], 2),
        ];

        if (array_key_exists('fidyahPerHari', $validated) && $validated['fidyahPerHari'] !== null) {
            $attributes['fidyah_per_hari'] = (int) $validated['fidyahPerHari'];
        }

        $updated = $this->masjids->update($masjid, $attributes);

        AuditLogService::log(
            'update_rates',
            'zis_mobile',
            "Pembaruan tarif Zakat Fitrah untuk {$updated->name}",
            $before,
            [
                'masjid_id' => $updated->id,
                'fitrah_uang_per_jiwa' => $updated->fitrah_uang_per_jiwa,
                'fitrah_beras_kg_per_jiwa' => $updated->fitrah_beras_kg_per_jiwa,
                'fidyah_per_hari' => $updated->fidyah_per_hari,
            ]
        );

        return $updated;
    }

    public function updateReceiptConfig(Masjid $masjid, array $validated): Masjid
    {
        $before = [
            'masjid_id' => $masjid->id,
            'receipt_header_title' => $masjid->receipt_header_title,
            'receipt_header_subtitle' => $masjid->receipt_header_subtitle,
            'receipt_footer_dua' => $masjid->receipt_footer_dua,
            'receipt_footer_note' => $masjid->receipt_footer_note,
        ];

        $updated = $this->masjids->update($masjid, [
            'receipt_header_title' => trim($validated['headerTitle']),
            'receipt_header_subtitle' => trim($validated['headerSubtitle']),
            'receipt_footer_dua' => trim($validated['footerDua']),
            'receipt_footer_note' => trim($validated['footerNote']),
        ]);

        AuditLogService::log(
            'update_receipt_config',
            'zis_mobile',
            "Pembaruan header/footer struk 58mm untuk {$updated->name}",
            $before,
            [
                'masjid_id' => $updated->id,
                'receipt_header_title' => $updated->receipt_header_title,
                'receipt_header_subtitle' => $updated->receipt_header_subtitle,
            ]
        );

        return $updated;
    }

    public function updatePrinter(Masjid $masjid, array $validated): Masjid
    {
        $before = [
            'masjid_id' => $masjid->id,
            'printer_device_name' => $masjid->printer_device_name,
            'printer_connected' => $masjid->printer_connected,
        ];

        $updated = $this->masjids->update($masjid, [
            'printer_device_name' => trim($validated['deviceName']),
            'printer_connected' => (bool) $validated['connected'],
            'printer_paper_width_mm' => (int) ($validated['paperWidthMm'] ?? 58),
        ]);

        AuditLogService::log(
            'update_printer',
            'zis_mobile',
            "Pembaruan konfigurasi printer Bluetooth {$updated->name}",
            $before,
            [
                'masjid_id' => $updated->id,
                'printer_device_name' => $updated->printer_device_name,
                'printer_connected' => $updated->printer_connected,
            ]
        );

        return $updated;
    }

    /**
     * @param  Collection<int, Masjid>  $accessibleMasjids
     */
    public function switchMasjid(
        Request $request,
        Masjid $currentMasjid,
        Collection $accessibleMasjids,
        string $targetMasjidId
    ): Masjid {
        $target = $accessibleMasjids->firstWhere('id', $targetMasjidId);

        if (! $target) {
            abort(403, 'Anda tidak memiliki akses ke masjid tersebut.');
        }

        $request->session()->put('active_masjid_id', $target->id);

        AuditLogService::log(
            'switch_masjid',
            'zis_mobile',
            "Berpindah posko aktif ke {$target->name}",
            ['masjid_id' => $currentMasjid->id],
            ['masjid_id' => $target->id]
        );

        return $target;
    }
}

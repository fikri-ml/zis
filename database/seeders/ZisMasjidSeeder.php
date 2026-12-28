<?php

namespace Database\Seeders;

use App\Models\Masjid;
use App\Models\ZisTransaction;
use Illuminate\Database\Seeder;

class ZisMasjidSeeder extends Seeder
{
    public function run(): void
    {
        $alIkhlas = Masjid::updateOrCreate(
            ['code' => 'AIK-BDG'],
            [
                'name' => 'Masjid Al-Ikhlas',
                'city' => 'Bandung',
                'address' => 'Jl. Cihampelas No. 114, Bandung',
                'hijri_year' => '1447H',
                'posko_label' => 'Ramadhan 1447H - Posko ZIS',
                'amil_name' => 'Ust. Ahmad Fauzan',
                'fitrah_uang_per_jiwa' => 45000,
                'fitrah_beras_kg_per_jiwa' => 2.5,
                'fidyah_per_hari' => 45000,
                'receipt_header_title' => 'PANITIA ZIS RAMADHAN 1447H',
                'receipt_header_subtitle' => 'Masjid Al-Ikhlas · Bandung',
                'receipt_footer_dua' => "Ajarakallahu fima a'thaita wa baraka laka fima abqaita wa ja'alahu laka thahuran.",
                'receipt_footer_note' => 'Jazakumullahu Khairan Katsiran',
                'printer_connected' => true,
                'printer_device_name' => 'RPP02N-58mm',
                'printer_paper_width_mm' => 58,
                'mustahik_target_kk' => 150,
                'mustahik_terverifikasi_kk' => 128,
                'mustahik_tersalurkan_kk' => 84,
                'mustahik_alokasi_beras_kg' => 750,
                'mustahik_alokasi_dana_rp' => 45000000,
                'mustahik_prioritas_asnaf' => 'Fakir, Miskin, Ibnu Sabil',
            ]
        );

        $agungBandung = Masjid::updateOrCreate(
            ['code' => 'MAB-BDG'],
            [
                'name' => 'Masjid Agung Bandung',
                'city' => 'Alun-Alun Bandung',
                'address' => 'Jl. Dalem Kaum No. 14, Bandung',
                'hijri_year' => '1447H',
                'posko_label' => 'Ramadhan 1447H - Posko Utama ZIS',
                'amil_name' => 'H. Ridwan Kamiluddin',
                'fitrah_uang_per_jiwa' => 45000,
                'fitrah_beras_kg_per_jiwa' => 2.5,
                'fidyah_per_hari' => 45000,
                'receipt_header_title' => 'PANITIA ZIS RAMADHAN 1447H',
                'receipt_header_subtitle' => 'Masjid Agung Bandung · Alun-Alun',
                'receipt_footer_dua' => "Ajarakallahu fima a'thaita wa baraka laka fima abqaita wa ja'alahu laka thahuran.",
                'receipt_footer_note' => 'Jazakumullahu Khairan Katsiran',
                'printer_connected' => true,
                'printer_device_name' => 'EP5802AI-BT',
                'printer_paper_width_mm' => 58,
                'mustahik_target_kk' => 420,
                'mustahik_terverifikasi_kk' => 385,
                'mustahik_tersalurkan_kk' => 210,
                'mustahik_alokasi_beras_kg' => 1600,
                'mustahik_alokasi_dana_rp' => 140000000,
                'mustahik_prioritas_asnaf' => '8 Asnaf (Prioritas Fakir & Miskin)',
            ]
        );

        $nurulIman = Masjid::updateOrCreate(
            ['code' => 'MNI-BDG'],
            [
                'name' => 'Masjid Nurul Iman',
                'city' => 'Buah Batu, Bandung',
                'address' => 'Jl. Margacinta No. 48, Bandung',
                'hijri_year' => '1447H',
                'posko_label' => 'Ramadhan 1447H - UPZ Nurul Iman',
                'amil_name' => 'Bpk. Hendra Kusuma',
                'fitrah_uang_per_jiwa' => 45000,
                'fitrah_beras_kg_per_jiwa' => 2.5,
                'fidyah_per_hari' => 45000,
                'receipt_header_title' => 'UPZ MASJID NURUL IMAN 1447H',
                'receipt_header_subtitle' => 'Masjid Nurul Iman · Buah Batu',
                'receipt_footer_dua' => "Ajarakallahu fima a'thaita wa baraka laka fima abqaita wa ja'alahu laka thahuran.",
                'receipt_footer_note' => 'Jazakumullahu Khairan Katsiran',
                'printer_connected' => false,
                'printer_device_name' => 'MPT-II-58mm',
                'printer_paper_width_mm' => 58,
                'mustahik_target_kk' => 95,
                'mustahik_terverifikasi_kk' => 76,
                'mustahik_tersalurkan_kk' => 38,
                'mustahik_alokasi_beras_kg' => 450,
                'mustahik_alokasi_dana_rp' => 30000000,
                'mustahik_prioritas_asnaf' => 'Fakir, Miskin, Amil',
            ]
        );

        $samples = [
            [
                'receipt_no' => 'ZIS-2026-0841',
                'masjid_id' => $alIkhlas->id,
                'muzakki_name' => 'Muhammad Haris',
                'phone' => '0812-3456-7890',
                'category' => 'fitrah_uang',
                'jiwa_count' => 4,
                'zakat_uang_amount' => 180000,
                'zakat_beras_kg' => 0,
                'infak_amount' => 50000,
                'total_uang' => 230000,
                'payment_method' => 'QRIS',
                'status' => 'LUNAS',
                'amil_name' => $alIkhlas->amil_name,
            ],
            [
                'receipt_no' => 'ZIS-2026-0840',
                'masjid_id' => $alIkhlas->id,
                'muzakki_name' => 'Siti Aminah',
                'phone' => '0813-2201-4490',
                'category' => 'fitrah_beras',
                'jiwa_count' => 3,
                'zakat_uang_amount' => 0,
                'zakat_beras_kg' => 7.5,
                'infak_amount' => 50000,
                'total_uang' => 50000,
                'payment_method' => 'Tunai',
                'status' => 'LUNAS',
                'amil_name' => $alIkhlas->amil_name,
            ],
            [
                'receipt_no' => 'ZIS-2026-0712',
                'masjid_id' => $agungBandung->id,
                'muzakki_name' => 'Hendra Wijaya',
                'phone' => '0811-2233-4455',
                'category' => 'fitrah_uang',
                'jiwa_count' => 6,
                'zakat_uang_amount' => 270000,
                'zakat_beras_kg' => 0,
                'infak_amount' => 250000,
                'total_uang' => 520000,
                'payment_method' => 'QRIS',
                'status' => 'LUNAS',
                'amil_name' => $agungBandung->amil_name,
            ],
            [
                'receipt_no' => 'ZIS-2026-0509',
                'masjid_id' => $nurulIman->id,
                'muzakki_name' => 'Fajar Ramadhan',
                'phone' => '0852-4411-9087',
                'category' => 'fitrah_uang',
                'jiwa_count' => 2,
                'zakat_uang_amount' => 90000,
                'zakat_beras_kg' => 0,
                'infak_amount' => 25000,
                'total_uang' => 115000,
                'payment_method' => 'Tunai',
                'status' => 'LUNAS',
                'amil_name' => $nurulIman->amil_name,
            ],
        ];

        foreach ($samples as $item) {
            ZisTransaction::updateOrCreate(
                ['receipt_no' => $item['receipt_no']],
                $item
            );
        }
    }
}

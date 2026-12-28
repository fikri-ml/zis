<?php

namespace Database\Seeders;

use App\Models\FundCategory;
use App\Models\FundType;
use Illuminate\Database\Seeder;

class FundCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $zakatType = FundType::find('ZAKAT');
        $infaqType = FundType::find('INFAQ');
        $sedekahType = FundType::find('SEDEKAH');
        $qurbanType = FundType::find('QURBAN');

        if ($zakatType) {
            $zakatMaal = FundCategory::updateOrCreate(
                ['id' => 'ZAKAT_MAAL'],
                [
                    'fund_type_id' => $zakatType->id,
                    'name' => 'Zakat Maal (Harta)',
                    'description' => 'Zakat yang dikeluarkan atas kepemilikan harta (tabungan, emas, perdagangan)',
                    'calculation_method' => 'PERCENTAGE',
                    'rate' => 2.5000,
                    'nisab_method' => 'GOLD_85G',
                    'is_active' => true,
                ]
            );

            FundCategory::updateOrCreate(
                ['id' => 'ZAKAT_FITRAH'],
                [
                    'fund_type_id' => $zakatType->id,
                    'name' => 'Zakat Fitrah',
                    'description' => 'Zakat kewajiban di bulan Ramadan berupa makanan pokok/setara',
                    'calculation_method' => 'FLAT',
                    'rate' => 0.0000,
                    'nisab_method' => 'NONE',
                    'is_active' => true,
                ]
            );

            FundCategory::updateOrCreate(
                ['id' => 'ZAKAT_PROFESI'],
                [
                    'fund_type_id' => $zakatType->id,
                    'name' => 'Zakat Penghasilan / Profesi',
                    'description' => 'Zakat atas pendapatan rutin / gaji',
                    'calculation_method' => 'PERCENTAGE',
                    'rate' => 2.5000,
                    'nisab_method' => 'GOLD_85G',
                    'is_active' => true,
                ]
            );
        }

        if ($infaqType) {
            FundCategory::updateOrCreate(
                ['id' => 'INFAQ_UMUM'],
                [
                    'fund_type_id' => $infaqType->id,
                    'name' => 'Infaq Operasional & Dakwah',
                    'description' => 'Infaq sukarela untuk operasional yayasan dan program dakwah',
                    'calculation_method' => 'NONE',
                    'rate' => 0.0000,
                    'nisab_method' => 'NONE',
                    'is_active' => true,
                ]
            );

            FundCategory::updateOrCreate(
                ['id' => 'INFAQ_YATIM'],
                [
                    'fund_type_id' => $infaqType->id,
                    'name' => 'Infaq Santunan Yatim & Dhuafa',
                    'description' => 'Infaq khusus program pemberdayaan dan santunan anak yatim',
                    'calculation_method' => 'NONE',
                    'rate' => 0.0000,
                    'nisab_method' => 'NONE',
                    'is_active' => true,
                ]
            );
        }

        if ($sedekahType) {
            FundCategory::updateOrCreate(
                ['id' => 'SEDEKAH_SUBUH'],
                [
                    'fund_type_id' => $sedekahType->id,
                    'name' => 'Sedekah Subuh',
                    'description' => 'Sedekah harian waktu subuh',
                    'calculation_method' => 'NONE',
                    'rate' => 0.0000,
                    'nisab_method' => 'NONE',
                    'is_active' => true,
                ]
            );
        }

        if ($qurbanType) {
            FundCategory::updateOrCreate(
                ['id' => 'QURBAN_KAMBING'],
                [
                    'fund_type_id' => $qurbanType->id,
                    'name' => 'Qurban Kambing / Domba',
                    'description' => 'Pembelian dan penyaluran 1 ekor kambing/domba qurban',
                    'calculation_method' => 'FLAT',
                    'rate' => 0.0000,
                    'nisab_method' => 'NONE',
                    'is_active' => true,
                ]
            );

            FundCategory::updateOrCreate(
                ['id' => 'QURBAN_SAPI'],
                [
                    'fund_type_id' => $qurbanType->id,
                    'name' => 'Qurban Sapi',
                    'description' => 'Pembelian dan penyaluran 1 ekor sapi qurban (kolektif/individu)',
                    'calculation_method' => 'FLAT',
                    'rate' => 0.0000,
                    'nisab_method' => 'NONE',
                    'is_active' => true,
                ]
            );
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\ContentCategory;
use App\Models\FundCategory;
use Illuminate\Database\Seeder;

class CampaignSeeder extends Seeder
{
    /**
     * Seed initial dummy campaigns.
     */
    public function run(): void
    {
        $kemanusiaanCat = ContentCategory::where('slug', 'kemanusiaan-bencana')->first() ?? ContentCategory::first();
        $pendidikanCat = ContentCategory::where('slug', 'pendidikan-beasiswa')->first() ?? ContentCategory::first();
        $zakatFund = FundCategory::where('name', 'like', '%Zakat%')->first() ?? FundCategory::first();
        $infakFund = FundCategory::where('name', 'like', '%Infak%')->first() ?? FundCategory::first();

        $defaultPresets = [
            ['label' => 'Paket Hemat', 'amount' => 10000],
            ['label' => 'Paket Bahagia', 'amount' => 20000],
            ['label' => 'Paket Kaya', 'amount' => 1000000],
            ['label' => 'Paket Have', 'amount' => 2000000],
        ];

        $campaigns = [
            [
                'title' => 'Bantuan Darurat Bencana Banjir Demak',
                'slug' => 'bantuan-darurat-bencana-banjir-demak',
                'campaign_type' => 'TIMED',
                'fund_category_id' => $infakFund?->id,
                'content_category_id' => $kemanusiaanCat?->id,
                'target_amount' => 100000000.00,
                'collected_amount' => 85500000.00,
                'donors_count' => 342,
                'start_date' => '2026-09-01',
                'end_date' => '2026-10-15',
                'min_donation' => 10000.00,
                'max_donation' => 50000000.00,
                'donation_presets' => $defaultPresets,
                'description' => 'Bantuan tanggap darurat untuk korban banjir di Kabupaten Demak, Jawa Tengah.',
                'story' => 'Ribuan rumah warga terendam banjir akibat luapan sungai. Mari kita bahu-membahu menyalurkan bantuan makanan siap saji, perlengkapan bayi, dan obat-obatan.',
                'status' => 'PUBLISHED',
                'is_featured' => true,
            ],
            [
                'title' => 'Beasiswa Santri Penghafal Al-Qur\'an 2026',
                'slug' => 'beasiswa-santri-penghafal-alquran-2026',
                'campaign_type' => 'TIMED',
                'fund_category_id' => $zakatFund?->id,
                'content_category_id' => $pendidikanCat?->id,
                'target_amount' => 150000000.00,
                'collected_amount' => 112000000.00,
                'donors_count' => 512,
                'start_date' => '2026-08-10',
                'end_date' => '2026-10-30',
                'min_donation' => 10000.00,
                'max_donation' => null,
                'donation_presets' => $defaultPresets,
                'description' => 'Dukungan perlengkapan dan biaya hidup santri tahfizh yatim dhuafa.',
                'story' => 'Memberikan kesempatan bagi 100 santri yatim dan dhuafa untuk menghafalkan Al-Qur\'an secara gratis selama 1 tahun penuh.',
                'status' => 'PUBLISHED',
                'is_featured' => true,
            ],
            [
                'title' => 'Program Sedekah Subuh Abadi & Operasional Pesantren',
                'slug' => 'program-sedekah-subuh-abadi-operasional-pesantren',
                'campaign_type' => 'OPEN_GOAL',
                'fund_category_id' => $infakFund?->id,
                'content_category_id' => $pendidikanCat?->id,
                'target_amount' => 0.00,
                'collected_amount' => 45200000.00,
                'donors_count' => 890,
                'start_date' => '2026-01-01',
                'end_date' => null,
                'min_donation' => 5000.00,
                'max_donation' => null,
                'donation_presets' => $defaultPresets,
                'description' => 'Wadah rutin sedekah subuh harian tanpa batas waktu untuk mendukung dakwah dan operasional pesantren.',
                'story' => 'Sedekah subuh yang rutin dikelola untuk membantu pemenuhan gizi santri, sarana prasarana, serta operasional harian lembaga.',
                'status' => 'PUBLISHED',
                'is_featured' => false,
            ],
        ];

        foreach ($campaigns as $campData) {
            Campaign::updateOrCreate(
                ['slug' => $campData['slug']],
                $campData
            );
        }
    }
}

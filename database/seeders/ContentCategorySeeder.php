<?php

namespace Database\Seeders;

use App\Models\ContentCategory;
use Illuminate\Database\Seeder;

class ContentCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            // Campaign Categories
            [
                'name' => 'Kemanusiaan & Bencana',
                'slug' => 'kemanusiaan-bencana',
                'type' => 'campaign',
                'description' => 'Kategori campaign tanggap darurat, bantuan korban bencana, dan kemanusiaan',
                'icon' => 'ki-outline ki-heart text-danger',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Pendidikan & Beasiswa',
                'slug' => 'pendidikan-beasiswa',
                'type' => 'campaign',
                'description' => 'Kategori campaign bantuan pendidikan, perlengkapan sekolah, dan beasiswa santri/siswa',
                'icon' => 'ki-outline ki-book text-primary',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Kesehatan & Medis',
                'slug' => 'kesehatan-medis',
                'type' => 'campaign',
                'description' => 'Kategori campaign bantuan biaya pengobatan dan fasilitas kesehatan',
                'icon' => 'ki-outline ki-pulse text-success',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Pembangunan Masjid & Pesantren',
                'slug' => 'pembangunan-masjid',
                'type' => 'campaign',
                'description' => 'Kategori campaign pembangunan dan renovasi rumah ibadah/pesantren',
                'icon' => 'ki-outline ki-home text-warning',
                'order' => 4,
                'is_active' => true,
            ],

            // Article Categories
            [
                'name' => 'Berita & Kegiatan Yayasan',
                'slug' => 'berita-kegiatan',
                'type' => 'article',
                'description' => 'Kategori artikel berita terbaru dan liputan kegiatan yayasan',
                'icon' => 'ki-outline ki-news text-info',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Edukasi Ziswaf & Syariah',
                'slug' => 'edukasi-ziswaf',
                'type' => 'article',
                'description' => 'Artikel seputar hukum zakat, infaq, sedekah, dan fiqih keuangan syariah',
                'icon' => 'ki-outline ki-teacher text-primary',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Kisah Inspiratif Donatur & Penerima',
                'slug' => 'kisah-inspiratif',
                'type' => 'article',
                'description' => 'Cerita inspiratif penyaluran manfaat dan pengalaman para donatur',
                'icon' => 'ki-outline ki-star text-warning',
                'order' => 3,
                'is_active' => true,
            ],

            // Event Categories
            [
                'name' => 'Tabligh Akbar & Kajian Routine',
                'slug' => 'tabligh-akbar-kajian',
                'type' => 'event',
                'description' => 'Kategori agenda kajian umum dan kegiatan keagamaan',
                'icon' => 'ki-outline ki-calendar text-primary',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Seminar & Workshop Social',
                'slug' => 'seminar-workshop',
                'type' => 'event',
                'description' => 'Kategori acara edukasi dan pelatihan pemberdayaan masyarakat',
                'icon' => 'ki-outline ki-profile-user text-success',
                'order' => 2,
                'is_active' => true,
            ],

            // Qurban Categories
            [
                'name' => 'Qurban Pelosok & Terpencil',
                'slug' => 'qurban-pelosok',
                'type' => 'qurban',
                'description' => 'Program penyaluran daging qurban ke daerah pelosok dan rawan gizi',
                'icon' => 'ki-outline ki-geolocation text-danger',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Qurban Kemandirian Peternak Lokal',
                'slug' => 'qurban-peternak-lokal',
                'type' => 'qurban',
                'description' => 'Program qurban dengan pemberdayaan peternak desa',
                'icon' => 'ki-outline ki-shop text-success',
                'order' => 2,
                'is_active' => true,
            ],

            // General Categories
            [
                'name' => 'Umum & Lainnya',
                'slug' => 'umum-lainnya',
                'type' => 'general',
                'description' => 'Kategori umum yang tidak terikat pada modul spesifik',
                'icon' => 'ki-outline ki-element-11 text-secondary',
                'order' => 99,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $cat) {
            ContentCategory::updateOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }
    }
}

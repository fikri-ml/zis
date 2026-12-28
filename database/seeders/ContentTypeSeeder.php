<?php

namespace Database\Seeders;

use App\Models\ContentType;
use Illuminate\Database\Seeder;

class ContentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            [
                'name' => 'Campaign Donasi',
                'code' => 'campaign',
                'description' => 'Tipe modul untuk program penggalangan dana dan campaign sosial',
                'icon' => 'ki-outline ki-heart text-danger',
                'is_active' => true,
            ],
            [
                'name' => 'Artikel & Berita',
                'code' => 'article',
                'description' => 'Tipe modul untuk artikel, berita, dan liputan yayasan',
                'icon' => 'ki-outline ki-news text-info',
                'is_active' => true,
            ],
            [
                'name' => 'Agenda Event',
                'code' => 'event',
                'description' => 'Tipe modul untuk agenda kegiatan, seminar, dan tabligh akbar',
                'icon' => 'ki-outline ki-calendar text-primary',
                'is_active' => true,
            ],
            [
                'name' => 'Program Qurban',
                'code' => 'qurban',
                'description' => 'Tipe modul untuk pengelompokan jenis dan wilayah qurban',
                'icon' => 'ki-outline ki-tag text-warning',
                'is_active' => true,
            ],
            [
                'name' => 'Umum / General',
                'code' => 'general',
                'description' => 'Tipe modul umum yang tidak terikat pada modul tertentu',
                'icon' => 'ki-outline ki-element-11 text-secondary',
                'is_active' => true,
            ],
        ];

        foreach ($types as $type) {
            ContentType::updateOrCreate(
                ['code' => $type['code']],
                $type
            );
        }
    }
}

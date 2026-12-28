<?php

namespace Modules\Administrator\Repositories\Organization;

use App\Models\Setting;

class ProfileSettingRepository
{
    protected const GROUP = 'organization';

    /**
     * Profile & branding setting definitions.
     */
    protected array $settingDefinitions = [
        'org_name' => [
            'type' => 'string',
            'default' => 'Yayasan Peduli Ummat Indonesia',
            'label' => 'Nama Resmi Organisasi',
            'description' => 'Nama resmi yayasan sesuai akta notaris pendirian',
        ],
        'org_brand_name' => [
            'type' => 'string',
            'default' => 'PeduliUmmat ID',
            'label' => 'Nama Populer / Brand',
            'description' => 'Nama panggilan atau brand yang dikenal masyarakat',
        ],
        'org_tagline' => [
            'type' => 'string',
            'default' => 'Jembatan Kebaikan untuk Ummat',
            'label' => 'Tagline / Slogan',
            'description' => 'Slogan atau motto visi yayasan',
        ],
        'org_description' => [
            'type' => 'string',
            'default' => 'Lembaga nirlaba yang berfokus pada pemberdayaan sosial, pendidikan yatim, kesehatan dhuafa, dan tanggap kebencanaan.',
            'label' => 'Profil Ringkas Organisasi',
            'description' => 'Deskripsi profil ringkas tentang fokus gerakan yayasan',
        ],
        'org_vision' => [
            'type' => 'string',
            'default' => 'Menjadi lembaga pengelola dana sosial dan kemanusiaan terpercaya, profesional, dan berdampak luas bagi kemandirian ummat.',
            'label' => 'Visi Organisasi',
            'description' => 'Pernyataan visi jangka panjang lembaga',
        ],
        'org_mission' => [
            'type' => 'string',
            'default' => "1. Mengelola donasi dan dana sosial secara amanah dan transparan.\n2. Memberdayakan masyarakat dhuafa melalui program berkelanjutan.\n3. Merespon cepat situasi darurat dan kebencanaan kemanusiaan.",
            'label' => 'Misi Organisasi',
            'description' => 'Daftar misi langkah strategis yayasan',
        ],
        'org_category_status' => [
            'type' => 'string',
            'default' => 'Yayasan Sosial',
            'label' => 'Kategori / Status Lembaga',
            'description' => 'Kategori lembaga (Yayasan Sosial, LAZ, Nazhir Wakaf, DKM/Masjid)',
        ],
        'org_logo' => [
            'type' => 'string',
            'default' => '',
            'label' => 'Logo Utama Organisasi',
            'description' => 'URL / path logo utama yayasan (format PNG/SVG transparan)',
        ],
        'org_logo_square' => [
            'type' => 'string',
            'default' => '',
            'label' => 'Logo Kotak / Icon',
            'description' => 'URL / path logo icon bujursangkar untuk avatar & favicon',
        ],
    ];

    /**
     * Get profile & branding settings.
     */
    public function getSettings(): array
    {
        $db = Setting::getGroup(self::GROUP);

        $result = [];
        foreach ($this->settingDefinitions as $key => $def) {
            $result[$key] = array_key_exists($key, $db) && $db[$key] !== null && $db[$key] !== ''
                ? $db[$key]
                : $def['default'];
        }

        return $result;
    }

    /**
     * Update profile & branding settings.
     */
    public function updateSettings(array $data): void
    {
        foreach ($this->settingDefinitions as $key => $def) {
            if (array_key_exists($key, $data)) {
                Setting::setValue(
                    key: $key,
                    value: $data[$key],
                    group: self::GROUP,
                    type: $def['type'],
                    label: $def['label'],
                    description: $def['description']
                );
            }
        }

        Setting::clearGroupCache(self::GROUP);
    }
}

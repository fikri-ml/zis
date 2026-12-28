<?php

namespace Modules\Administrator\Repositories\Organization;

use App\Models\Setting;

class LegalSettingRepository
{
    protected const GROUP = 'organization';

    /**
     * Legal & licensing setting definitions.
     */
    protected array $settingDefinitions = [
        'org_deed_number' => [
            'type' => 'string',
            'default' => 'AHU-0012345.AH.01.04.Tahun 2020',
            'label' => 'Nomor Akta Notaris',
            'description' => 'Nomor akta notaris pendirian yayasan',
        ],
        'org_deed_date' => [
            'type' => 'string',
            'default' => '2020-08-17',
            'label' => 'Tanggal Akta Pendirian',
            'description' => 'Tanggal penetapan akta notaris',
        ],
        'org_kemenkumham_number' => [
            'type' => 'string',
            'default' => 'AHU-0012345.AH.01.04.Tahun 2020',
            'label' => 'Nomor SK Kemenkumham',
            'description' => 'Nomor Surat Keputusan pengesahan Kemenkumham RI',
        ],
        'org_pub_license_number' => [
            'type' => 'string',
            'default' => '123/HUK-UND/2024',
            'label' => 'Nomor Izin PUB Kemensos',
            'description' => 'Nomor Izin Pengumpulan Uang dan Barang dari Kemensos / Dinsos',
        ],
        'org_npwp' => [
            'type' => 'string',
            'default' => '01.234.567.8-901.000',
            'label' => 'NPWP Yayasan',
            'description' => 'Nomor Pokok Wajib Pajak badan atas nama yayasan',
        ],
        'org_nib' => [
            'type' => 'string',
            'default' => '1234567890123',
            'label' => 'Nomor Induk Berusaha (NIB)',
            'description' => 'Nomor NIB dari sistem OSS',
        ],
    ];

    /**
     * Get legal & licensing settings.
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
     * Update legal & licensing settings.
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

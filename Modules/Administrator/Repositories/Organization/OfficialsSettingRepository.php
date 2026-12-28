<?php

namespace Modules\Administrator\Repositories\Organization;

use App\Models\Setting;
use Illuminate\Support\Str;

class OfficialsSettingRepository
{
    protected const GROUP = 'organization';

    /**
     * Officials, digital stamp, receipt & social settings.
     */
    protected array $settingDefinitions = [
        'org_leader_name' => [
            'type' => 'string',
            'default' => 'H. Ahmad Syarifuddin, M.E.I',
            'label' => 'Nama Ketua / Direktur Yayasan',
            'description' => 'Nama pimpinan utama penanggung jawab kuitansi donasi',
        ],
        'org_leader_title' => [
            'type' => 'string',
            'default' => 'Ketua Pengurus Yayasan',
            'label' => 'Jabatan Pimpinan',
            'description' => 'Jabatan resmi penandatangan dokumen & kuitansi',
        ],
        'org_advisor_name' => [
            'type' => 'string',
            'default' => 'Prof. Dr. KH. Abdullah Mansur, MA',
            'label' => 'Nama Pembina / Penasihat',
            'description' => 'Nama ketua dewan pembina yayasan',
        ],
        'org_sharia_advisor' => [
            'type' => 'string',
            'default' => 'Dr. H. Muhammad Zulkarnain, Lc., MA',
            'label' => 'Dewan Pengawas Syariah (DPS)',
            'description' => 'Nama ketua / anggota Dewan Pengawas Syariah',
        ],
        'org_stamp_image' => [
            'type' => 'string',
            'default' => '',
            'label' => 'Stempel Resmi Yayasan',
            'description' => 'Gambar stempel digital transparan untuk e-Receipt kuitansi donasi',
        ],
        'org_signature_image' => [
            'type' => 'string',
            'default' => '',
            'label' => 'Tanda Tangan Pimpinan',
            'description' => 'Gambar tanda tangan digital transparan untuk e-Receipt kuitansi donasi',
        ],
        'org_social_instagram' => [
            'type' => 'string',
            'default' => '',
            'label' => 'Akun Instagram',
            'description' => 'Akun profil Instagram resmi yayasan',
        ],
        'org_social_youtube' => [
            'type' => 'string',
            'default' => '',
            'label' => 'Akun YouTube',
            'description' => 'Channel YouTube resmi yayasan',
        ],
        'org_social_tiktok' => [
            'type' => 'string',
            'default' => '',
            'label' => 'Akun TikTok',
            'description' => 'Akun TikTok resmi yayasan',
        ],
        'org_social_facebook' => [
            'type' => 'string',
            'default' => '',
            'label' => 'Akun Facebook',
            'description' => 'Halaman Facebook resmi yayasan',
        ],
        'org_officials' => [
            'type' => 'json',
            'default' => [
                [
                    'id' => 'off_pembina',
                    'name' => 'Prof. Dr. KH. Abdullah Mansur, MA',
                    'position' => 'Ketua Dewan Pembina',
                    'category' => 'Dewan Pembina',
                    'photo' => null,
                    'order' => 1,
                ],
                [
                    'id' => 'off_dps',
                    'name' => 'Dr. H. Muhammad Zulkarnain, Lc., MA',
                    'position' => 'Dewan Pengawas Syariah',
                    'category' => 'Dewan Pengawas Syariah',
                    'photo' => null,
                    'order' => 2,
                ],
                [
                    'id' => 'off_ketua',
                    'name' => 'H. Ahmad Syarifuddin, M.E.I',
                    'position' => 'Ketua Pengurus Yayasan',
                    'category' => 'Pengurus Harian',
                    'photo' => null,
                    'order' => 3,
                ],
            ],
            'label' => 'Daftar Pengurus Yayasan',
            'description' => 'Daftar dinamis dewan pengurus, pembina, pengawas, dan struktur organisasi yayasan beserta foto',
        ],
    ];

    /**
     * Get officials & receipt settings.
     */
    public function getSettings(): array
    {
        $db = Setting::getGroup(self::GROUP);

        $result = [];
        foreach ($this->settingDefinitions as $key => $def) {
            $val = array_key_exists($key, $db) && $db[$key] !== null && $db[$key] !== ''
                ? $db[$key]
                : $def['default'];

            if ($key === 'org_officials') {
                if (is_string($val)) {
                    $decoded = json_decode($val, true);
                    $val = is_array($decoded) ? $decoded : $def['default'];
                }
                if (!is_array($val) || empty($val)) {
                    $val = [
                        [
                            'id' => 'off_pembina',
                            'name' => $db['org_advisor_name'] ?? 'Prof. Dr. KH. Abdullah Mansur, MA',
                            'position' => 'Ketua Dewan Pembina',
                            'category' => 'Dewan Pembina',
                            'photo' => null,
                            'order' => 1,
                        ],
                        [
                            'id' => 'off_dps',
                            'name' => $db['org_sharia_advisor'] ?? 'Dr. H. Muhammad Zulkarnain, Lc., MA',
                            'position' => 'Dewan Pengawas Syariah',
                            'category' => 'Dewan Pengawas Syariah',
                            'photo' => null,
                            'order' => 2,
                        ],
                        [
                            'id' => 'off_ketua',
                            'name' => $db['org_leader_name'] ?? 'H. Ahmad Syarifuddin, M.E.I',
                            'position' => $db['org_leader_title'] ?? 'Ketua Pengurus Yayasan',
                            'category' => 'Pengurus Harian',
                            'photo' => null,
                            'order' => 3,
                        ],
                    ];
                }
            }

            $result[$key] = $val;
        }

        return $result;
    }

    /**
     * Get pure dynamic officials list.
     */
    public function getOfficialsList(): array
    {
        $settings = $this->getSettings();
        return is_array($settings['org_officials']) ? $settings['org_officials'] : [];
    }

    /**
     * Save an official member (create or update).
     */
    public function saveOfficialMember(array $memberData, ?string $photoPath = null): array
    {
        $officials = $this->getOfficialsList();

        $id = !empty($memberData['id']) ? $memberData['id'] : 'off_' . Str::ulid();
        $isExisting = false;
        $oldPhoto = null;

        $newMember = [
            'id' => $id,
            'name' => trim($memberData['name'] ?? ''),
            'position' => trim($memberData['position'] ?? ''),
            'category' => trim($memberData['category'] ?? 'Pengurus Harian'),
            'photo' => $photoPath,
            'order' => isset($memberData['order']) ? (int) $memberData['order'] : count($officials) + 1,
        ];

        foreach ($officials as $index => $item) {
            if (($item['id'] ?? null) === $id) {
                $isExisting = true;
                $oldPhoto = $item['photo'] ?? null;

                // Keep existing photo if no new file uploaded and not requested to remove
                if ($photoPath === null) {
                    $newMember['photo'] = !empty($memberData['remove_photo']) ? null : $oldPhoto;
                }

                $officials[$index] = $newMember;
                break;
            }
        }

        if (!$isExisting) {
            $officials[] = $newMember;
        }

        // Sort by order
        usort($officials, fn($a, $b) => ($a['order'] ?? 0) <=> ($b['order'] ?? 0));

        Setting::setValue(
            key: 'org_officials',
            value: $officials,
            group: self::GROUP,
            type: 'json',
            label: 'Daftar Pengurus Yayasan',
            description: 'Daftar dinamis dewan pengurus, pembina, pengawas, dan struktur organisasi yayasan beserta foto'
        );

        Setting::clearGroupCache(self::GROUP);

        return [
            'member' => $newMember,
            'old_photo' => ($photoPath !== null || !empty($memberData['remove_photo'])) ? $oldPhoto : null,
        ];
    }

    /**
     * Delete an official member by ID.
     */
    public function deleteOfficialMember(string $id): ?string
    {
        $officials = $this->getOfficialsList();
        $oldPhoto = null;
        $filtered = [];

        foreach ($officials as $item) {
            if (($item['id'] ?? null) === $id) {
                $oldPhoto = $item['photo'] ?? null;
            } else {
                $filtered[] = $item;
            }
        }

        Setting::setValue(
            key: 'org_officials',
            value: array_values($filtered),
            group: self::GROUP,
            type: 'json',
            label: 'Daftar Pengurus Yayasan',
            description: 'Daftar dinamis dewan pengurus, pembina, pengawas, dan struktur organisasi yayasan beserta foto'
        );

        Setting::clearGroupCache(self::GROUP);

        return $oldPhoto;
    }

    /**
     * Update officials & receipt settings.
     */
    public function updateSettings(array $data): void
    {
        foreach ($this->settingDefinitions as $key => $def) {
            if (array_key_exists($key, $data)) {
                $val = $data[$key];
                if ($def['type'] === 'json' && is_string($val)) {
                    $val = json_decode($val, true) ?? $val;
                }

                Setting::setValue(
                    key: $key,
                    value: $val,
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

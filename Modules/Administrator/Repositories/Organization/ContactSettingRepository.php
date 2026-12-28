<?php

namespace Modules\Administrator\Repositories\Organization;

use App\Models\Setting;

class ContactSettingRepository
{
    protected const GROUP = 'organization';

    /**
     * Contact, address, dynamic schedules & social media setting definitions.
     */
    protected array $settingDefinitions = [
        'org_email' => [
            'type' => 'string',
            'default' => 'info@peduliummat.or.id',
            'label' => 'Email Resmi',
            'description' => 'Alamat email korespondensi resmi lembaga',
        ],
        'org_phone' => [
            'type' => 'string',
            'default' => '(024) 87654321',
            'label' => 'Telepon Kantor',
            'description' => 'Nomor telepon kantor / sekretariat',
        ],
        'org_whatsapp_cs' => [
            'type' => 'string',
            'default' => '081234567890',
            'label' => 'WhatsApp CS Layanan Donatur',
            'description' => 'Nomor WhatsApp resmi layanan donatur',
        ],
        'org_address' => [
            'type' => 'string',
            'default' => 'Jl. Pemuda No. 108, Sekayu, Kec. Semarang Tengah',
            'label' => 'Alamat Lengkap Kantor Pusat',
            'description' => 'Alamat fisik markaz / kantor pusat yayasan',
        ],
        'org_city' => [
            'type' => 'string',
            'default' => 'Kota Semarang',
            'label' => 'Kota / Kabupaten',
            'description' => 'Kota / Kabupaten domisili kantor',
        ],
        'org_province' => [
            'type' => 'string',
            'default' => 'Jawa Tengah',
            'label' => 'Provinsi',
            'description' => 'Provinsi domisili kantor',
        ],
        'org_postal_code' => [
            'type' => 'string',
            'default' => '50132',
            'label' => 'Kode Pos',
            'description' => 'Kode pos kantor',
        ],
        'org_maps_url' => [
            'type' => 'string',
            'default' => 'https://maps.google.com',
            'label' => 'Tautan Google Maps',
            'description' => 'Link lokasi Google Maps kantor yayasan',
        ],
        'org_office_hours' => [
            'type' => 'string',
            'default' => 'Senin - Kamis: 08.00 - 16.30 WIB | Jumat: 08.00 - 16.00 WIB',
            'label' => 'Jam Layanan Operasional (Ringkasan)',
            'description' => 'Ringkasan jam operasional untuk tampilan footer dan notifikasi',
        ],
        'org_office_schedules' => [
            'type' => 'json',
            'default' => [
                [
                    'id' => 'sch_1',
                    'day_range' => 'Senin - Kamis',
                    'start_time' => '08:00',
                    'end_time' => '16:30',
                    'timezone' => 'WIB',
                    'status' => 'open',
                    'note' => '',
                ],
                [
                    'id' => 'sch_2',
                    'day_range' => 'Jumat',
                    'start_time' => '08:00',
                    'end_time' => '16:00',
                    'timezone' => 'WIB',
                    'status' => 'open',
                    'note' => 'Istirahat Shalat Jumat 11.30 - 13.00 WIB',
                ],
                [
                    'id' => 'sch_3',
                    'day_range' => 'Sabtu',
                    'start_time' => '08:00',
                    'end_time' => '13:00',
                    'timezone' => 'WIB',
                    'status' => 'limited',
                    'note' => 'Layanan Konsultasi & Donasi Terbatas',
                ],
                [
                    'id' => 'sch_4',
                    'day_range' => 'Ahad & Libur Nasional',
                    'start_time' => '',
                    'end_time' => '',
                    'timezone' => 'WIB',
                    'status' => 'closed',
                    'note' => 'Tutup (Layanan Online via WhatsApp Tetap Aktif)',
                ],
            ],
            'label' => 'Jadwal Jam Layanan Operasional Lengkap',
            'description' => 'Daftar jadwal jam operasional dinamis per kelompok hari',
        ],
        'org_social_instagram' => [
            'type' => 'string',
            'default' => 'https://instagram.com/peduliummat.id',
            'label' => 'Akun Instagram',
            'description' => 'Akun Instagram resmi yayasan',
        ],
        'org_social_youtube' => [
            'type' => 'string',
            'default' => 'https://youtube.com/@peduliummat',
            'label' => 'Channel YouTube',
            'description' => 'Channel YouTube resmi dokumentasi penyaluran donasi',
        ],
        'org_social_tiktok' => [
            'type' => 'string',
            'default' => 'https://tiktok.com/@peduliummat',
            'label' => 'Akun TikTok',
            'description' => 'Akun TikTok resmi yayasan',
        ],
        'org_social_facebook' => [
            'type' => 'string',
            'default' => 'https://facebook.com/peduliummat.id',
            'label' => 'Halaman Facebook',
            'description' => 'Halaman Facebook resmi yayasan',
        ],
    ];

    /**
     * Get contact & location settings.
     */
    public function getSettings(): array
    {
        $db = Setting::getGroup(self::GROUP);

        $result = [];
        foreach ($this->settingDefinitions as $key => $def) {
            $val = array_key_exists($key, $db) && $db[$key] !== null && $db[$key] !== ''
                ? $db[$key]
                : $def['default'];

            if ($key === 'org_office_schedules') {
                if (is_string($val)) {
                    $decoded = json_decode($val, true);
                    $val = is_array($decoded) ? $decoded : $def['default'];
                }
                if (!is_array($val) || empty($val)) {
                    $val = $def['default'];
                }
            }

            $result[$key] = $val;
        }

        return $result;
    }

    /**
     * Update contact & location settings.
     */
    public function updateSettings(array $data): void
    {
        // Auto-generate or sync org_office_hours summary if schedules provided and hours not manually overridden
        if (isset($data['org_office_schedules']) && is_array($data['org_office_schedules']) && empty($data['org_office_hours'])) {
            $summaryParts = [];
            foreach ($data['org_office_schedules'] as $sch) {
                $day = trim($sch['day_range'] ?? '');
                if (empty($day)) continue;

                $status = $sch['status'] ?? 'open';
                if ($status === 'closed') {
                    $summaryParts[] = "{$day}: Tutup";
                } elseif (!empty($sch['start_time']) && !empty($sch['end_time'])) {
                    $tz = !empty($sch['timezone']) ? ' ' . $sch['timezone'] : ' WIB';
                    $summaryParts[] = "{$day}: {$sch['start_time']} - {$sch['end_time']}{$tz}";
                }
            }
            if (!empty($summaryParts)) {
                $data['org_office_hours'] = implode(' | ', $summaryParts);
            }
        }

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

<?php

namespace Modules\Administrator\Repositories\Organization;

use App\Models\Setting;

class PolicySettingRepository
{
    protected const GROUP = 'organization';

    /**
     * Policy, Terms, Privacy and Disclaimer setting definitions.
     */
    protected array $settingDefinitions = [
        'org_terms_conditions' => [
            'type' => 'text',
            'default' => '<h3>1. Ketentuan Umum</h3><p>Selamat datang di platform donasi resmi Yayasan Peduli Ummat Indonesia. Dengan mengakses dan menggunakan platform ini, donatur dan pengguna menyetujui seluruh syarat dan ketentuan yang berlaku.</p><h3>2. Akad Donasi & Pembayaran</h3><p>Setiap donasi yang disalurkan melalui platform ini bersifat sukarela (hibah/infak/sedekah/wakaf) tanpa paksaan. Donatur bertanggung jawab atas keabsahan sumber dana yang didonasikan.</p><h3>3. Penyaluran Dana & Pelaporan</h3><p>Yayasan berkomitmen menyalurkan donasi kepada penerima manfaat yang berhak secara amanah, transparan, dan akuntabel. Laporan penyaluran dipublikasikan secara berkala melalui platform dan media resmi yayasan.</p><h3>4. Pembatalan Donasi</h3><p>Donasi yang telah berhasil diverifikasi oleh sistem perbankan/payment gateway tidak dapat ditarik kembali (non-refundable), kecuali terjadi kesalahan teknis sistem pembayaran ganda yang dapat dibuktikan.</p>',
            'label' => 'Syarat & Ketentuan Layanan (Terms & Conditions)',
            'description' => 'Teks Syarat dan Ketentuan resmi yayasan untuk donatur dan pengguna platform',
        ],
        'org_privacy_policy' => [
            'type' => 'text',
            'default' => '<h3>1. Pengumpulan Data Pribadi</h3><p>Kami menghormati privasi Anda sesuai dengan Undang-Undang Perlindungan Data Pribadi (UU PDP). Data yang kami kumpulkan meliputi nama, alamat email, nomor telepon/WhatsApp, dan rincian transaksi donasi semata-mata untuk pencatatan dan pengiriman bukti donasi.</p><h3>2. Kerahasiaan & Pilihan Donatur Anonim</h3><p>Donatur memiliki hak penuh untuk memilih opsi "Hamba Allah" (Donasi Anonim). Nama donatur tidak akan ditampilkan pada daftar donatur publik jika opsi anonim dipilih.</p><h3>3. Keamanan Informasi</h3><p>Kami menerapkan standar keamanan teknis dan organisasi untuk melindungi data pribadi donatur dari akses tidak sah, kebocoran, atau perubahan data tanpa izin.</p><h3>4. Pembagian Data ke Pihak Ketiga</h3><p>Yayasan tidak akan pernah menjual, menyewakan, atau membagikan data pribadi donatur kepada pihak ketiga mana pun di luar kebutuhan pemrosesan transaksi pembayaran resmi.</p>',
            'label' => 'Kebijakan Privasi (Privacy Policy)',
            'description' => 'Teks Kebijakan Privasi dan Perlindungan Data Pribadi Donatur',
        ],
        'org_disclaimer' => [
            'type' => 'text',
            'default' => '<h3>1. Ketepatan Informasi Program</h3><p>Seluruh informasi mengenai penerima manfaat, target donasi, dan dokumentasi program yang tercantum di platform disajikan berdasarkan verifikasi tim lapangan yayasan dengan prinsip kehati-hatian.</p><h3>2. Batasan Tanggung Jawab Transaksi Pihak Ketiga</h3><p>Yayasan tidak bertanggung jawab atas kegagalan transaksi yang disebabkan oleh gangguan jaringan telekomunikasi, pemeliharaan sistem perbankan, atau kesalahan input nominal oleh donatur.</p><h3>3. Keadaan Kahar (Force Majeure)</h3><p>Dalam kondisi darurat bencana alam, perang, atau situasi kahar lainnya, yayasan berhak mengalihkan prioritas penyaluran bantuan ke lokasi yang paling membutuhkan sesuai asas kemaslahatan darurat.</p>',
            'label' => 'Sanggahan (Disclaimer)',
            'description' => 'Teks Sanggahan & Batasan Tanggung Jawab operasional dan penyaluran',
        ],
        'org_terms_updated_at' => [
            'type' => 'string',
            'default' => '2026-10-17',
            'label' => 'Tanggal Pembaruan Terakhir Kebijakan',
            'description' => 'Tanggal revisi atau pembaruan terakhir dokumen kebijakan hukum',
        ],
    ];

    /**
     * Get policy settings.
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
     * Update policy settings.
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

        // Automatically touch org_terms_updated_at if not explicitly provided
        if (! isset($data['org_terms_updated_at'])) {
            Setting::setValue(
                key: 'org_terms_updated_at',
                value: now()->toDateString(),
                group: self::GROUP,
                type: 'string',
                label: 'Tanggal Pembaruan Terakhir Kebijakan',
                description: 'Tanggal revisi atau pembaruan terakhir dokumen kebijakan hukum'
            );
        }

        Setting::clearGroupCache(self::GROUP);
    }
}

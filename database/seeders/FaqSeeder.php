<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\User;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::first();

        $faqs = [
            [
                'question' => 'Bagaimana cara berdonasi di platform ini?',
                'answer' => 'Pilih campaign program yang ingin Anda dukung, klik tombol "Donasi Sekarang", masukkan nominal donasi dan identitas Anda, lalu pilih kanal pembayaran (Transfer Bank, Virtual Account, atau QRIS) yang diinginkan.',
                'category' => ['Donasi', 'Pembayaran'],
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'question' => 'Metode pembayaran apa saja yang didukung?',
                'answer' => 'Kami mendukung berbagai kanal pembayaran mulai dari Transfer Bank Manual (BCA, Mandiri, BNI, BRI), Virtual Account otomatis, Dompet Digital & QRIS (GoPay, OVO, ShopeePay, Dana, LinkAja), hingga penerimaan donasi tunai/offline.',
                'category' => ['Pembayaran', 'Transfer Bank'],
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'question' => 'Apakah saya bisa berdonasi secara anonim (Hamba Allah)?',
                'answer' => 'Ya, Anda cukup mencentang opsi "Sembunyikan nama saya (Hamba Allah)" pada form donasi. Nama Anda tidak akan ditampilkan di daftar donatur publik.',
                'category' => ['Akun', 'Donatur'],
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'question' => 'Bagaimana saya mendapatkan bukti tanda terima donasi?',
                'answer' => 'Setelah pembayaran Anda berhasil terverifikasi oleh sistem, invoice digital dan bukti penerimaan donasi resmi akan langsung dikirimkan ke email dan nomor WhatsApp yang Anda daftarkan.',
                'category' => ['Donasi', 'Bukti Transfer'],
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'question' => 'Bagaimana transparansi penyaluran dana yang telah terkumpul?',
                'answer' => 'Setiap penyaluran dana program akan didokumentasikan dan dilaporkan secara berkala melalui tab "Kabar Terbaru" pada halaman campaign dan modul laporan program penyaluran yayasan.',
                'category' => ['Penyaluran', 'Transparansi'],
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($faqs as $faqData) {
            $faqData['created_by_user_id'] = $admin?->id;
            Faq::updateOrCreate(
                ['question' => $faqData['question']],
                $faqData
            );
        }
    }
}

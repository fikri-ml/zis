<?php

namespace Database\Seeders;

use App\Models\NotificationTemplate;
use Illuminate\Database\Seeder;

class NotificationTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $templates = [
            [
                'event_key' => 'user_invitation',
                'name' => 'Undangan Pengguna (User Invitation)',
                'description' => 'Notifikasi dikirimkan saat administrator mengundang staf atau pengguna baru ke sistem.',
                'is_active' => true,
                'is_whatsapp_enabled' => true,
                'is_email_enabled' => true,
                'sort_order' => 1,
                'available_variables' => [
                    '{name}' => 'Nama Pengguna',
                    '{email}' => 'Email Pengguna',
                    '{role}' => 'Role / Hak Akses',
                    '{invitation_url}' => 'Tautan Undangan & Buat Password',
                    '{app_name}' => 'Nama Organisasi / Platform',
                    '{expired_at}' => 'Batas Waktu Tautan',
                ],
                'whatsapp_body' => "Halo *{name}*,\n\nAnda telah diundang untuk bergabung sebagai *{role}* di platform *{app_name}*.\n\nSilakan klik tautan berikut untuk membuat kata sandi dan mengaktifkan akun Anda:\n{invitation_url}\n\nTautan ini berlaku sampai {expired_at}.\n\nSalam hangat,\n*{app_name}*",
                'email_subject' => "Undangan Bergabung ke {app_name}",
                'email_body' => "<p>Halo <strong>{name}</strong>,</p><p>Anda telah diundang sebagai <strong>{role}</strong> di platform <strong>{app_name}</strong>.</p><p>Untuk mengaktifkan akun dan mengatur kata sandi Anda, silakan klik tombol di bawah ini:</p><p style=\"text-align: center; margin: 30px 0;\"><a href=\"{invitation_url}\" style=\"background-color: #009ef7; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 6px; font-weight: bold; display: inline-block;\">Aktifkan Akun Saya</a></p><p>Tautan ini berlaku sampai <strong>{expired_at}</strong>. Jika tombol tidak berfungsi, salin tautan berikut ke browser Anda:<br/><a href=\"{invitation_url}\">{invitation_url}</a></p><p>Salam hangat,<br/>Tim {app_name}</p>",
            ],
            [
                'event_key' => 'forgot_password',
                'name' => 'Lupa Kata Sandi (Forgot Password)',
                'description' => 'Notifikasi instruksi dan tautan reset kata sandi saat pengguna meminta pemulihan akun.',
                'is_active' => true,
                'is_whatsapp_enabled' => true,
                'is_email_enabled' => true,
                'sort_order' => 2,
                'available_variables' => [
                    '{name}' => 'Nama Pengguna',
                    '{reset_url}' => 'Tautan Reset Kata Sandi',
                    '{app_name}' => 'Nama Organisasi / Platform',
                    '{expired_at}' => 'Batas Waktu Tautan',
                ],
                'whatsapp_body' => "Halo *{name}*,\n\nKami menerima permintaan untuk mereset kata sandi akun Anda di *{app_name}*.\n\nKlik link di bawah ini untuk mengatur kata sandi baru Anda:\n{reset_url}\n\nTautan ini berlaku sampai {expired_at}. Jika Anda tidak meminta reset kata sandi, abaikan pesan ini.\n\nTerima kasih,\n*{app_name}*",
                'email_subject' => "Permintaan Reset Kata Sandi - {app_name}",
                'email_body' => "<p>Halo <strong>{name}</strong>,</p><p>Kami menerima permintaan untuk mereset kata sandi akun Anda di <strong>{app_name}</strong>.</p><p>Silakan klik tombol di bawah ini untuk membuat kata sandi baru:</p><p style=\"text-align: center; margin: 30px 0;\"><a href=\"{reset_url}\" style=\"background-color: #f1416c; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 6px; font-weight: bold; display: inline-block;\">Reset Kata Sandi</a></p><p>Tautan ini berlaku hingga <strong>{expired_at}</strong>. Jika Anda tidak merasa melakukan permintaan ini, akun Anda tetap aman dan abaikan email ini.</p><p>Salam,<br/>Tim {app_name}</p>",
            ],
            [
                'event_key' => 'donation_commitment',
                'name' => 'Komitmen Donasi (Donation Commitment)',
                'description' => 'Notifikasi invoice dan petunjuk pembayaran segera setelah donatur mengisi formulir komitmen donasi.',
                'is_active' => true,
                'is_whatsapp_enabled' => true,
                'is_email_enabled' => true,
                'sort_order' => 3,
                'available_variables' => [
                    '{donor_name}' => 'Nama Donatur',
                    '{invoice_number}' => 'Nomor Invoice',
                    '{campaign_title}' => 'Judul Program / Kampanye',
                    '{amount}' => 'Nominal Pokok Donasi',
                    '{unique_code}' => 'Kode Unik',
                    '{total_amount}' => 'Total Transfer Pembayaran',
                    '{payment_method}' => 'Nama Metode Pembayaran',
                    '{account_number}' => 'Nomor Rekening / No. VA',
                    '{account_name}' => 'Nama Pemilik Rekening / Bank',
                    '{expired_at}' => 'Batas Waktu Pembayaran',
                    '{payment_url}' => 'Tautan Halaman Pembayaran / Instruksi',
                    '{app_name}' => 'Nama Organisasi / Platform',
                ],
                'whatsapp_body' => "Assalamu'alaikum Warahmatullahi Wabarakatuh,\n\nHalo Kak *{donor_name}*,\nTerima kasih telah berkomitmen berdonasi untuk program *{campaign_title}* melalui *{app_name}*.\n\nBerikut rincian donasi Anda:\n📄 *No. Invoice:* {invoice_number}\n💰 *Nominal:* Rp {amount}\n🔢 *Kode Unik:* Rp {unique_code}\n💵 *Total Transfer:* *Rp {total_amount}* *(Wajib Tepat)*\n💳 *Metode:* {payment_method}\n🏦 *No. Rekening/VA:* {account_number}\n👤 *Atas Nama:* {account_name}\n\n⏰ Batas pembayaran sebelum *{expired_at}*.\n\nInstruksi lengkap dan konfirmasi transfer dapat diakses di:\n{payment_url}\n\nSemoga niat baik Kakak mendatangkan keberkahan yang berlipat. Aamiin.",
                'email_subject' => "[Invoice {invoice_number}] Menunggu Pembayaran Donasi {campaign_title}",
                'email_body' => "<p>Yth. <strong>{donor_name}</strong>,</p><p>Terima kasih atas komitmen donasi Anda untuk program <strong>{campaign_title}</strong>.</p><div style=\"background-color: #f8f9fa; border-left: 4px solid #50cd89; padding: 15px; margin: 20px 0;\"><p style=\"margin: 5px 0;\"><strong>No. Invoice:</strong> {invoice_number}</p><p style=\"margin: 5px 0;\"><strong>Total Pembayaran:</strong> <span style=\"font-size: 18px; color: #181c32; font-weight: bold;\">Rp {total_amount}</span></p><p style=\"margin: 5px 0;\"><strong>Metode:</strong> {payment_method}</p><p style=\"margin: 5px 0;\"><strong>No. Rekening / VA:</strong> <code>{account_number}</code> ({account_name})</p><p style=\"margin: 5px 0;\"><strong>Batas Waktu:</strong> {expired_at}</p></div><p style=\"text-align: center; margin: 25px 0;\"><a href=\"{payment_url}\" style=\"background-color: #50cd89; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 6px; font-weight: bold; display: inline-block;\">Lihat Instruksi Pembayaran</a></p><p>Salam hangat,<br/>Tim {app_name}</p>",
            ],
            [
                'event_key' => 'donation_reminder',
                'name' => 'Pengingat Donasi (Donation Reminder)',
                'description' => 'Notifikasi pengingat sebelum batas waktu pembayaran komitmen donasi berakhir.',
                'is_active' => true,
                'is_whatsapp_enabled' => true,
                'is_email_enabled' => true,
                'sort_order' => 4,
                'available_variables' => [
                    '{donor_name}' => 'Nama Donatur',
                    '{invoice_number}' => 'Nomor Invoice',
                    '{campaign_title}' => 'Judul Program / Kampanye',
                    '{total_amount}' => 'Total Transfer Pembayaran',
                    '{payment_method}' => 'Nama Metode Pembayaran',
                    '{account_number}' => 'Nomor Rekening / No. VA',
                    '{account_name}' => 'Nama Pemilik Rekening / Bank',
                    '{expired_at}' => 'Batas Waktu Pembayaran',
                    '{payment_url}' => 'Tautan Halaman Pembayaran',
                    '{app_name}' => 'Nama Organisasi / Platform',
                ],
                'whatsapp_body' => "Halo Kak *{donor_name}*,\n\nSekadar mengingatkan bahwa donasi Kakak untuk program *{campaign_title}* dengan No. Invoice *{invoice_number}* sebesar *Rp {total_amount}* masih menunggu pembayaran.\n\n⏰ Batas pembayaran tersisa hingga *{expired_at}*.\n\nSilakan transfer ke:\n*{payment_method}*: {account_number} (a.n. {account_name})\n\nDetail pembayaran:\n{payment_url}\n\nTerima kasih atas kepedulian dan kebaikan Kakak! 😊",
                'email_subject' => "[Pengingat] Pembayaran Donasi {invoice_number} Segera Berakhir",
                'email_body' => "<p>Halo <strong>{donor_name}</strong>,</p><p>Kami ingin mengingatkan bahwa tagihan komitmen donasi Anda untuk <strong>{campaign_title}</strong> akan segera berakhir pada <strong>{expired_at}</strong>.</p><p>Total Tagihan: <strong>Rp {total_amount}</strong><br/>Metode: {payment_method} ({account_number} a.n. {account_name})</p><p style=\"text-align: center; margin: 25px 0;\"><a href=\"{payment_url}\" style=\"background-color: #ffc700; color: #181c32; padding: 12px 24px; text-decoration: none; border-radius: 6px; font-weight: bold; display: inline-block;\">Selesaikan Pembayaran Sekarang</a></p><p>Terima kasih atas kepedulian Anda.<br/>Tim {app_name}</p>",
            ],
            [
                'event_key' => 'donation_success',
                'name' => 'Donasi Berhasil (Donation Success)',
                'description' => 'Notifikasi konfirmasi bahwa donasi telah berhasil diverifikasi dan dana telah diterima.',
                'is_active' => true,
                'is_whatsapp_enabled' => true,
                'is_email_enabled' => true,
                'sort_order' => 5,
                'available_variables' => [
                    '{donor_name}' => 'Nama Donatur',
                    '{invoice_number}' => 'Nomor Invoice',
                    '{campaign_title}' => 'Judul Program / Kampanye',
                    '{amount}' => 'Nominal Donasi Diterima',
                    '{paid_at}' => 'Waktu Pembayaran Diverifikasi',
                    '{receipt_url}' => 'Tautan Unduh Kwitansi Donasi',
                    '{app_name}' => 'Nama Organisasi / Platform',
                ],
                'whatsapp_body' => "Alhamdulillah, donasi Anda telah kami terima! 🎉\n\nHalo Kak *{donor_name}*,\nPembayaran donasi untuk program *{campaign_title}* sebesar *Rp {amount}* telah berhasil diverifikasi pada *{paid_at}*.\n\nNo. Invoice: {invoice_number}\n\nUnduh kwitansi resmi donasi Anda melalui tautan berikut:\n{receipt_url}\n\nJazakumullah khairan katsiran atas donasi dan kebaikan Kakak. Semoga Allah menggantinya dengan berkah berlipat ganda. Aamiin.",
                'email_subject' => "[Kwitansi Donasi] Pembayaran Donasi {campaign_title} Berhasil",
                'email_body' => "<p>Alhamdulillah, Yth. <strong>{donor_name}</strong>,</p><p>Pembayaran donasi Anda untuk program <strong>{campaign_title}</strong> telah berhasil kami terima dan diverifikasi pada <strong>{paid_at}</strong>.</p><div style=\"background-color: #e8fff3; border: 1px solid #50cd89; border-radius: 8px; padding: 20px; margin: 20px 0; text-align: center;\"><p style=\"margin: 0; color: #50cd89; font-weight: bold;\">DONASI BERHASIL</p><h2 style=\"margin: 10px 0; color: #181c32;\">Rp {amount}</h2><p style=\"margin: 0; color: #7e8299;\">No. Transaksi: {invoice_number}</p></div><p style=\"text-align: center; margin: 25px 0;\"><a href=\"{receipt_url}\" style=\"background-color: #50cd89; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 6px; font-weight: bold; display: inline-block;\">Unduh Kwitansi Resmi (PDF)</a></p><p>Terima kasih telah menjadi bagian dari kebaikan ini.<br/>Tim {app_name}</p>",
            ],
            [
                'event_key' => 'donation_canceled',
                'name' => 'Donasi Dibatalkan (Donation Canceled)',
                'description' => 'Notifikasi saat donasi dibatalkan atau batas waktu pembayaran habis (kadaluarsa).',
                'is_active' => true,
                'is_whatsapp_enabled' => true,
                'is_email_enabled' => true,
                'sort_order' => 6,
                'available_variables' => [
                    '{donor_name}' => 'Nama Donatur',
                    '{invoice_number}' => 'Nomor Invoice',
                    '{campaign_title}' => 'Judul Program / Kampanye',
                    '{amount}' => 'Nominal Donasi',
                    '{reason}' => 'Alasan Pembatalan / Kadaluarsa',
                    '{reorder_url}' => 'Tautan Donasi Ulang',
                    '{app_name}' => 'Nama Organisasi / Platform',
                ],
                'whatsapp_body' => "Halo Kak *{donor_name}*,\n\nTransaksi donasi untuk program *{campaign_title}* dengan No. Invoice *{invoice_number}* (Rp {amount}) telah dibatalkan karena: *{reason}*.\n\nJika Kakak masih berkenan menyalurkan kebaikan untuk program ini, silakan buat donasi baru melalui tautan berikut:\n{reorder_url}\n\nTerima kasih atas perhatian Kakak.\nSalam,\n*{app_name}*",
                'email_subject' => "Informasi Pembatalan Transaksi Donasi {invoice_number}",
                'email_body' => "<p>Halo <strong>{donor_name}</strong>,</p><p>Kami menginformasikan bahwa transaksi donasi Anda untuk program <strong>{campaign_title}</strong> (Invoice: <strong>{invoice_number}</strong>) sebesar <strong>Rp {amount}</strong> telah dibatalkan karena: <em>{reason}</em>.</p><p>Jika Anda masih ingin berdonasi untuk program ini, Anda dapat melakukan pemesanan ulang melalui tautan berikut:</p><p style=\"text-align: center; margin: 25px 0;\"><a href=\"{reorder_url}\" style=\"background-color: #009ef7; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 6px; font-weight: bold; display: inline-block;\">Donasi Ulang Sekarang</a></p><p>Salam hangat,<br/>Tim {app_name}</p>",
            ],
        ];

        foreach ($templates as $tmpl) {
            NotificationTemplate::updateOrCreate(
                ['event_key' => $tmpl['event_key']],
                $tmpl
            );
        }
    }
}

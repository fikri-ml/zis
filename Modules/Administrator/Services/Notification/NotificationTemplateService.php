<?php

namespace Modules\Administrator\Services\Notification;

use App\Models\NotificationTemplate;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Modules\Administrator\Repositories\Notification\NotificationTemplateRepository;
use Modules\Administrator\Services\WebSetting\EmailSettingService;

class NotificationTemplateService
{
    public function __construct(
        protected NotificationTemplateRepository $repository
    ) {}

    /**
     * Get paginated notification templates.
     */
    public function getPaginatedTemplates(array $filters = []): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    /**
     * Get statistics summary counts.
     */
    public function getStatistics(): array
    {
        return $this->repository->getCounts();
    }

    /**
     * Get all notification templates.
     */
    public function getAllTemplates(): Collection
    {
        return $this->repository->getAll();
    }

    /**
     * Update an existing notification template.
     */
    public function updateTemplate(NotificationTemplate $template, array $data, ?User $user = null): bool
    {
        if ($user && ! $template->created_by_user_id) {
            $data['created_by_user_id'] = $user->id;
        }

        $waEnabled = filter_var($data['is_whatsapp_enabled'] ?? $template->is_whatsapp_enabled, FILTER_VALIDATE_BOOLEAN);
        $emailEnabled = filter_var($data['is_email_enabled'] ?? $template->is_email_enabled, FILTER_VALIDATE_BOOLEAN);

        // Auto sync is_active based on whether at least one channel is active
        $data['is_active'] = $waEnabled || $emailEnabled;

        return $this->repository->update($template, $data);
    }

    /**
     * Fast inline toggle for WhatsApp or Email channel.
     */
    public function toggleChannel(NotificationTemplate $template, string $channel, bool $enabled): bool
    {
        $payload = [];
        if ($channel === 'whatsapp') {
            $payload['is_whatsapp_enabled'] = $enabled;
            $payload['is_active'] = $enabled || (bool) $template->is_email_enabled;
        } elseif ($channel === 'email') {
            $payload['is_email_enabled'] = $enabled;
            $payload['is_active'] = $enabled || (bool) $template->is_whatsapp_enabled;
        }

        return $this->repository->update($template, $payload);
    }

    /**
     * Generate sample dummy parameters based on available variables.
     */
    public function getSampleVariables(NotificationTemplate $template): array
    {
        return [
            '{name}' => 'Ahmad Fauzi',
            '{donor_name}' => 'Ahmad Fauzi',
            '{email}' => 'ahmad.fauzi@example.com',
            '{role}' => 'Pengurus / Relawan',
            '{invitation_url}' => url('/invitation/sample-token-123456'),
            '{reset_url}' => url('/reset-password/sample-token-123456'),
            '{app_name}' => config('app.name', 'OpenDonasi'),
            '{expired_at}' => now()->addDay()->translatedFormat('d F Y, H:i') . ' WIB',
            '{invoice_number}' => 'INV-' . date('Ymd') . '-0089',
            '{campaign_title}' => 'Sedekah Pembangunan Sumur Air Bersih',
            '{amount}' => '250.000',
            '{unique_code}' => '342',
            '{total_amount}' => '250.342',
            '{payment_method}' => 'Transfer Bank BCA',
            '{payment_channel}' => 'Manual Transfer',
            '{account_number}' => '123-456-7890',
            '{account_name}' => 'Yayasan ' . config('app.name', 'OpenDonasi'),
            '{payment_url}' => url('/donations/payment/INV-' . date('Ymd') . '-0089'),
            '{paid_at}' => now()->translatedFormat('d F Y, H:i') . ' WIB',
            '{receipt_url}' => url('/donations/receipt/INV-' . date('Ymd') . '-0089.pdf'),
            '{reason}' => 'Batas waktu pembayaran 24 jam telah berakhir',
            '{reorder_url}' => url('/campaigns/sumur-air-bersih'),
        ];
    }

    /**
     * Simulate sending a test message.
     */
    public function sendTestNotification(NotificationTemplate $template, string $channel, string $recipient): array
    {
        $variables = $this->getSampleVariables($template);

        if ($channel === 'whatsapp') {
            $renderedBody = $template->getParsedWhatsAppBody($variables);

            Log::info("Test WhatsApp Sent to {$recipient}: {$renderedBody}");

            return [
                'status' => 'success',
                'channel' => 'whatsapp',
                'recipient' => $recipient,
                'message' => 'Simulasi pesan WhatsApp berhasil diproses.',
                'preview' => $renderedBody,
            ];
        }

        if ($channel === 'email') {
            $renderedSubject = $template->getParsedEmailSubject($variables);
            $renderedBody = $template->getParsedEmailBody($variables);

            $fullHtml = view('emails.layout', [
                'content' => $renderedBody,
                'title' => $renderedSubject,
                'header_badge' => $template->name,
                'preheader' => trim(preg_replace('/\s+/', ' ', strip_tags($renderedBody))),
            ])->render();

            try {
                app(EmailSettingService::class)->applyMailConfig();

                $appName = config('mail.from.name') ?: config('app.name', 'OpenDonasi');
                $fromEmail = config('mail.from.address');

                Mail::html($fullHtml, function ($message) use ($recipient, $renderedSubject, $fromEmail, $appName) {
                    $message->to($recipient)->subject($renderedSubject);
                    if (! empty($fromEmail)) {
                        $message->from($fromEmail, $appName);
                    }
                });

                Log::info("Test Email Sent to {$recipient} [{$renderedSubject}] using emails.layout");

                return [
                    'status' => 'success',
                    'channel' => 'email',
                    'recipient' => $recipient,
                    'message' => "Email uji coba berhasil dikirim ke {$recipient}.",
                    'subject' => $renderedSubject,
                    'preview' => $renderedBody,
                    'html_preview' => $fullHtml,
                ];
            } catch (\Throwable $e) {
                Log::error("Gagal mengirim email uji coba notifikasi ke {$recipient}: " . $e->getMessage(), [
                    'exception' => $e,
                ]);

                return [
                    'status' => 'error',
                    'channel' => 'email',
                    'recipient' => $recipient,
                    'message' => 'Gagal mengirim email uji coba: ' . $e->getMessage(),
                    'subject' => $renderedSubject,
                    'preview' => $renderedBody,
                    'html_preview' => $fullHtml,
                ];
            }
        }

        return [
            'status' => 'error',
            'message' => 'Saluran tidak valid.',
        ];
    }
}

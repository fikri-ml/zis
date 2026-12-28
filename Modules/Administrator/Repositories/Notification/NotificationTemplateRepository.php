<?php

namespace Modules\Administrator\Repositories\Notification;

use App\Models\NotificationTemplate;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class NotificationTemplateRepository
{
    /**
     * Get paginated notification templates with search & channel filter.
     */
    public function getPaginated(array $filters = []): LengthAwarePaginator
    {
        $search = $filters['search'] ?? null;
        $channel = $filters['channel'] ?? 'All';
        $perPage = (int) ($filters['per_page'] ?? 10);

        return NotificationTemplate::with('creator')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('event_key', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($channel && $channel !== 'All', function ($query) use ($channel) {
                if ($channel === 'whatsapp') {
                    $query->where('is_whatsapp_enabled', true);
                } elseif ($channel === 'email') {
                    $query->where('is_email_enabled', true);
                } elseif ($channel === 'dual') {
                    $query->where('is_whatsapp_enabled', true)
                        ->where('is_email_enabled', true);
                } elseif ($channel === 'disabled') {
                    $query->where('is_whatsapp_enabled', false)
                        ->where('is_email_enabled', false);
                }
            })
            ->orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'asc')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Get all notification templates ordered by sort_order.
     */
    public function getAll(): Collection
    {
        return NotificationTemplate::with('creator')
            ->orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'asc')
            ->get();
    }

    /**
     * Get statistics summary counts.
     */
    public function getCounts(): array
    {
        return [
            'total' => NotificationTemplate::count(),
            'wa_active' => NotificationTemplate::where('is_whatsapp_enabled', true)->count(),
            'email_active' => NotificationTemplate::where('is_email_enabled', true)->count(),
            'disabled' => NotificationTemplate::where('is_whatsapp_enabled', false)->where('is_email_enabled', false)->count(),
        ];
    }

    /**
     * Find notification template by ID.
     */
    public function findById(string $id): ?NotificationTemplate
    {
        return NotificationTemplate::find($id);
    }

    /**
     * Find notification template by event key.
     */
    public function findByEventKey(string $eventKey): ?NotificationTemplate
    {
        return NotificationTemplate::where('event_key', $eventKey)->first();
    }

    /**
     * Update notification template.
     */
    public function update(NotificationTemplate $template, array $data): bool
    {
        return $template->update($data);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationTemplate extends Model
{
    use HasFactory, HasUlids;

    protected $fillable = [
        'event_key',
        'name',
        'description',
        'is_active',
        'is_whatsapp_enabled',
        'is_email_enabled',
        'email_subject',
        'email_body',
        'whatsapp_body',
        'available_variables',
        'sort_order',
        'created_by_user_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_whatsapp_enabled' => 'boolean',
        'is_email_enabled' => 'boolean',
        'available_variables' => 'array',
        'sort_order' => 'integer',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Replace placeholders with provided key-value pairs.
     */
    public function renderText(string $templateText, array $variables = []): string
    {
        $replace = [];
        foreach ($variables as $key => $val) {
            $formattedKey = str_starts_with($key, '{') ? $key : '{' . $key . '}';
            $replace[$formattedKey] = (string) $val;
        }

        return strtr($templateText, $replace);
    }

    public function getParsedWhatsAppBody(array $variables = []): string
    {
        return $this->renderText($this->whatsapp_body ?? '', $variables);
    }

    public function getParsedEmailSubject(array $variables = []): string
    {
        return $this->renderText($this->email_subject ?? '', $variables);
    }

    public function getParsedEmailBody(array $variables = []): string
    {
        return $this->renderText($this->email_body ?? '', $variables);
    }
}

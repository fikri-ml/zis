<?php

namespace Modules\Administrator\Requests\Notification;

use Illuminate\Foundation\Http\FormRequest;

class NotificationTemplateUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'is_whatsapp_enabled' => 'required|boolean',
            'is_email_enabled' => 'required|boolean',
            'whatsapp_body' => 'nullable|string',
            'email_subject' => 'nullable|string|max:255',
            'email_body' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'is_whatsapp_enabled.required' => 'Pengaturan saluran WhatsApp wajib ditentukan.',
            'is_email_enabled.required' => 'Pengaturan saluran Email wajib ditentukan.',
            'email_subject.max' => 'Subjek email maksimal 255 karakter.',
        ];
    }
}

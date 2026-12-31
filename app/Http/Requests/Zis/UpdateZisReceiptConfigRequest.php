<?php

namespace App\Http\Requests\Zis;

use Illuminate\Foundation\Http\FormRequest;

class UpdateZisReceiptConfigRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'headerTitle' => ['required', 'string', 'max:120'],
            'headerSubtitle' => ['required', 'string', 'max:120'],
            'footerDua' => ['required', 'string', 'max:400'],
            'footerNote' => ['required', 'string', 'max:120'],
        ];
    }
}

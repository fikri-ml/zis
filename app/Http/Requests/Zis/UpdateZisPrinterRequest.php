<?php

namespace App\Http\Requests\Zis;

use Illuminate\Foundation\Http\FormRequest;

class UpdateZisPrinterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'deviceName' => ['required', 'string', 'max:80'],
            'connected' => ['required', 'boolean'],
            'paperWidthMm' => ['nullable', 'in:58,80'],
        ];
    }
}

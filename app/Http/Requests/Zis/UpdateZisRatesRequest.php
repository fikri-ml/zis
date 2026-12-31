<?php

namespace App\Http\Requests\Zis;

use Illuminate\Foundation\Http\FormRequest;

class UpdateZisRatesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'fitrahUangPerJiwa' => ['required', 'integer', 'min:0'],
            'fitrahBerasKgPerJiwa' => ['required', 'numeric', 'min:0.5', 'max:20'],
            'fidyahPerHari' => ['nullable', 'integer', 'min:0'],
        ];
    }
}

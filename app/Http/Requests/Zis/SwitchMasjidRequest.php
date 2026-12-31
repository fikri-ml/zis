<?php

namespace App\Http\Requests\Zis;

use Illuminate\Foundation\Http\FormRequest;

class SwitchMasjidRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'masjidId' => ['required', 'string'],
        ];
    }
}

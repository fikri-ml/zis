<?php

namespace App\Http\Requests\Zis;

use Illuminate\Foundation\Http\FormRequest;

class StoreZisTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'muzakkiName' => ['required', 'string', 'max:160'],
            'phone' => ['nullable', 'string', 'max:32'],
            'paymentMethod' => ['required', 'in:Tunai,QRIS,Transfer'],

            // Multi-item payload
            'items' => ['required_without:category', 'array', 'min:1', 'max:20'],
            'items.*.category' => ['required_with:items', 'in:fitrah_uang,fitrah_beras,infak_sedekah,fidyah,zakat_maal'],
            'items.*.jiwaCount' => ['nullable', 'integer', 'min:0', 'max:100'],
            'items.*.amountUang' => ['nullable', 'integer', 'min:0'],
            'items.*.fidyahRate' => ['nullable', 'integer', 'min:0'],

            // Legacy single-item fallback
            'category' => ['required_without:items', 'in:fitrah_uang,fitrah_beras,infak_sedekah,fidyah,zakat_maal'],
            'jiwaCount' => ['nullable', 'integer', 'min:0', 'max:100'],
            'zakatUangAmount' => ['nullable', 'integer', 'min:0'],
            'fidyahRate' => ['nullable', 'integer', 'min:0'],
            'infakAmount' => ['nullable', 'integer', 'min:0'],
        ];
    }
}

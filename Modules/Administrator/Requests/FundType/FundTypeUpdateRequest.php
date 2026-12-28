<?php

namespace Modules\Administrator\Requests\FundType;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FundTypeUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $fundTypeId = $this->route('fundType')?->id ?? $this->input('id');

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('fund_types', 'name')->ignore($fundTypeId)],
            'description' => ['nullable', 'string'],
            'active' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.unique' => 'Nama Jenis Dana ini sudah terdaftar.',
        ];
    }
}

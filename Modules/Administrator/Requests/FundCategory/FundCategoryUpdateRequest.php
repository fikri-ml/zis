<?php

namespace Modules\Administrator\Requests\FundCategory;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FundCategoryUpdateRequest extends FormRequest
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
        $categoryId = $this->route('fundCategory')?->id ?? $this->input('id');

        return [
            'fund_type_id' => ['required', 'exists:fund_types,id'],
            'name' => ['required', 'string', 'max:255', Rule::unique('fund_categories', 'name')->ignore($categoryId)],
            'description' => ['nullable', 'string'],
            'calculation_method' => ['nullable', 'string', 'max:50'],
            'rate' => ['nullable', 'numeric', 'min:0'],
            'nisab_method' => ['nullable', 'string', 'max:50'],
            'is_active' => ['nullable', 'boolean'],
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
            'name.unique' => 'Nama Kategori Dana ini sudah terdaftar.',
        ];
    }
}

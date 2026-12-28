<?php

namespace Modules\Administrator\Requests\FundCategory;

use Illuminate\Foundation\Http\FormRequest;

class FundCategoryStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare input for validation.
     */
    protected function prepareForValidation(): void
    {
        if (empty($this->id) && ! empty($this->name)) {
            $this->merge([
                'id' => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::slug($this->name, '_')),
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id' => ['required', 'string', 'max:100', 'unique:fund_categories,id'],
            'fund_type_id' => ['required', 'exists:fund_types,id'],
            'name' => ['required', 'string', 'max:255', 'unique:fund_categories,name'],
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
            'id.unique' => 'Kategori dana dengan ID (:input) sudah terdaftar. Silakan gunakan nama lain.',
            'name.unique' => 'Nama Kategori Dana ini sudah terdaftar.',
        ];
    }
}

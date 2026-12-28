<?php

namespace Modules\Administrator\Requests\QurbanPackage;

use Illuminate\Foundation\Http\FormRequest;

class QurbanPackageUpdateRequest extends FormRequest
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
        $packageId = $this->route('qurbanPackage') ? $this->route('qurbanPackage')->id : null;

        return [
            'campaign_id' => 'nullable|exists:campaigns,id',
            'fund_category_id' => 'nullable|exists:fund_categories,id',
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:qurban_packages,slug,' . $packageId,
            'animal_type' => 'required|string|in:KAMBING,DOMBA,SAPI_SEEKOR,SAPI_KOLEKTIF,UNTA',
            'weight_range' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'operational_fee' => 'nullable|numeric|min:0',
            'max_capacity' => 'nullable|integer|min:1',
            'stock' => 'nullable|integer|min:0',
            'target_location' => 'nullable|string|max:255',
            'image' => 'nullable', // file image or existing string path or null
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string|max:255',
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
            'name.required' => 'Nama paket qurban wajib diisi.',
            'animal_type.required' => 'Tipe hewan qurban wajib dipilih.',
            'price.required' => 'Harga paket qurban wajib diisi.',
            'price.numeric' => 'Harga paket harus berupa angka.',
            'image.max' => 'Ukuran gambar paket qurban tidak boleh lebih dari 2 MB.',
        ];
    }
}

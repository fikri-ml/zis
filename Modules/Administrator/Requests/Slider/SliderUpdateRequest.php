<?php

namespace Modules\Administrator\Requests\Slider;

use Illuminate\Foundation\Http\FormRequest;

class SliderUpdateRequest extends FormRequest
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
        return [
            'title' => 'required|string|max:255',
            'caption' => 'nullable|string|max:1000',
            'image' => 'nullable', // allow file upload or existing string path or null
            'link_url' => 'nullable|url|max:255',
            'button_text' => 'nullable|string|max:100',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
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
            'title.required' => 'Judul slider wajib diisi.',
            'title.max' => 'Judul slider tidak boleh lebih dari 255 karakter.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar yang diperbolehkan adalah jpeg, png, jpg, webp, atau gif.',
            'image.max' => 'Ukuran gambar slider tidak boleh lebih dari 2MB.',
            'link_url.url' => 'Format URL target link tidak valid.',
        ];
    }
}

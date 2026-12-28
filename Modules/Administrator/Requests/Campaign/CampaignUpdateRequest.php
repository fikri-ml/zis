<?php

namespace Modules\Administrator\Requests\Campaign;

use Illuminate\Foundation\Http\FormRequest;

class CampaignUpdateRequest extends FormRequest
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
        $campaign = $this->route('campaign');
        $campaignId = is_object($campaign) ? $campaign->id : $campaign;

        return [
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:campaigns,slug,' . $campaignId,
            'campaign_type' => 'required|string|in:TIMED,OPEN_GOAL',
            'fund_category_id' => 'nullable|exists:fund_categories,id',
            'content_category_id' => 'nullable|exists:content_categories,id',
            'target_amount' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'min_donation' => 'nullable|numeric|min:0',
            'max_donation' => 'nullable|numeric|min:0',
            'donation_presets' => 'nullable|array',
            'donation_presets.*.label' => 'nullable|string|max:255',
            'donation_presets.*.amount' => 'nullable|numeric|min:0',
            'thumbnail' => 'nullable', // allow file image or existing string path or null
            'description' => 'nullable|string',
            'story' => 'nullable|string',
            'status' => 'required|string|in:DRAFT,PUBLISHED,PAUSED,COMPLETED,ARCHIVED',
            'is_featured' => 'nullable|boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:1000',
            'meta_keywords' => 'nullable|string|max:500',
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
            'title.required' => 'Judul campaign wajib diisi.',
            'thumbnail.max' => 'Ukuran file banner / creative image tidak boleh lebih dari 2 MB.',
        ];
    }
}

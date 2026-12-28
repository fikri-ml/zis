<?php

namespace Modules\Administrator\Requests\Article;

use Illuminate\Foundation\Http\FormRequest;

class ArticleUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $article = $this->route('article');
        $articleId = $article ? $article->id : null;

        return [
            'content_category_id' => 'nullable|exists:content_categories,id',
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:articles,slug,' . $articleId,
            'author_name' => 'nullable|string|max:255',
            'thumbnail' => 'nullable',
            'excerpt' => 'nullable|string',
            'content' => 'nullable|string',
            'status' => 'required|string|in:DRAFT,PUBLISHED,ARCHIVED',
            'is_featured' => 'nullable|boolean',
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string|max:255',
            'canonical_url' => 'nullable|url|max:255',
            'og_image' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul artikel wajib diisi.',
            'title.max' => 'Judul artikel maksimal 255 karakter.',
            'slug.unique' => 'Slug artikel sudah digunakan, silakan gunakan slug lain.',
            'status.required' => 'Status publikasi artikel wajib dipilih.',
            'status.in' => 'Status artikel tidak valid.',
        ];
    }
}

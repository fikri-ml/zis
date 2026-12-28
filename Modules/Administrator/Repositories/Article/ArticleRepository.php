<?php

namespace Modules\Administrator\Repositories\Article;

use App\Models\Article;
use App\Models\ContentCategory;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ArticleRepository
{
    /**
     * Get paginated articles list.
     */
    public function getPaginated(array $filters = []): LengthAwarePaginator
    {
        $search = $filters['search'] ?? null;
        $categoryId = $filters['category_id'] ?? null;
        $status = $filters['status'] ?? null;
        $perPage = (int) ($filters['per_page'] ?? 10);

        return Article::with(['contentCategory', 'author'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%")
                        ->orWhere('author_name', 'like', "%{$search}%");
                });
            })
            ->when($categoryId && $categoryId !== 'All', function ($query) use ($categoryId) {
                $query->where('content_category_id', $categoryId);
            })
            ->when($status && $status !== 'All', function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderBy('created_at', 'desc')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Get article categories for dropdown list.
     */
    public function getArticleCategories(): Collection
    {
        return ContentCategory::where('is_active', true)
            ->where(function ($query) {
                $query->where('type', 'article')
                    ->orWhere('type', 'general')
                    ->orWhereNull('type');
            })
            ->select('id', 'name', 'slug', 'type')
            ->orderBy('name', 'asc')
            ->get();
    }

    /**
     * Find article by ID.
     */
    public function findById(string $id): ?Article
    {
        return Article::with(['contentCategory', 'author'])->find($id);
    }

    /**
     * Create article.
     */
    public function create(array $data): Article
    {
        return Article::create($data);
    }

    /**
     * Update article.
     */
    public function update(Article $article, array $data): bool
    {
        return $article->update($data);
    }

    /**
     * Delete article.
     */
    public function delete(Article $article): ?bool
    {
        return $article->delete();
    }
}

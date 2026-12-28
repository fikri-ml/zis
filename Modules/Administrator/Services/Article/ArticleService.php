<?php

namespace Modules\Administrator\Services\Article;

use App\Models\Article;
use App\Models\User;
use App\Traits\HasWebpUploads;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Modules\Administrator\Repositories\Article\ArticleRepository;

class ArticleService
{
    use HasWebpUploads;

    public function __construct(
        protected ArticleRepository $repository
    ) {}

    /**
     * Get paginated articles.
     */
    public function list(array $filters = []): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    /**
     * Get active article categories.
     */
    public function getArticleCategories(): Collection
    {
        return $this->repository->getArticleCategories();
    }

    /**
     * Store new article.
     */
    public function store(array $data, ?User $user = null): Article
    {
        if (empty($data['slug']) && ! empty($data['title'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        if (empty($data['author_id']) && $user) {
            $data['author_id'] = $user->id;
        }

        if (empty($data['author_name']) && $user) {
            $data['author_name'] = $user->name;
        }

        if (isset($data['thumbnail']) && $data['thumbnail'] instanceof UploadedFile) {
            $data['thumbnail'] = $this->uploadWebp(
                file: $data['thumbnail'],
                directory: 'uploads/articles',
                quality: 85,
                maxWidth: 1200
            );
        } else {
            unset($data['thumbnail']);
        }

        if (($data['status'] ?? 'DRAFT') === 'PUBLISHED' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        $data['is_featured'] = isset($data['is_featured']) ? (bool) $data['is_featured'] : false;

        // Auto fallbacks for SEO & Social sharing
        if (empty($data['meta_title']) && ! empty($data['title'])) {
            $data['meta_title'] = $data['title'];
        }
        if (empty($data['meta_description'])) {
            if (! empty($data['excerpt'])) {
                $data['meta_description'] = Str::limit(strip_tags($data['excerpt']), 160);
            } elseif (! empty($data['content'])) {
                $data['meta_description'] = Str::limit(strip_tags($data['content']), 160);
            }
        }
        if (empty($data['canonical_url']) && ! empty($data['slug'])) {
            $data['canonical_url'] = url('/artikel/' . $data['slug']);
        }
        if (empty($data['og_image']) && ! empty($data['thumbnail'])) {
            $data['og_image'] = $data['thumbnail'];
        }

        return $this->repository->create($data);
    }

    /**
     * Update existing article.
     */
    public function update(Article $article, array $data): bool
    {
        if (empty($data['slug']) && ! empty($data['title'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        if (isset($data['thumbnail']) && $data['thumbnail'] instanceof UploadedFile) {
            if ($article->thumbnail) {
                $this->deleteWebp($article->thumbnail);
            }

            $data['thumbnail'] = $this->uploadWebp(
                file: $data['thumbnail'],
                directory: 'uploads/articles',
                quality: 85,
                maxWidth: 1200
            );
        } elseif (array_key_exists('thumbnail', $data) && (is_null($data['thumbnail']) || $data['thumbnail'] === '' || $data['thumbnail'] === 'null')) {
            if ($article->thumbnail) {
                $this->deleteWebp($article->thumbnail);
            }
            $data['thumbnail'] = null;
        } else {
            unset($data['thumbnail']);
        }

        if (isset($data['status'])) {
            if ($data['status'] === 'PUBLISHED' && empty($article->published_at) && empty($data['published_at'])) {
                $data['published_at'] = now();
            }
        }

        if (isset($data['is_featured'])) {
            $data['is_featured'] = (bool) $data['is_featured'];
        }

        // Auto fallbacks for SEO & Social sharing if left empty
        if (empty($data['meta_title']) && ! empty($data['title'])) {
            $data['meta_title'] = $data['title'];
        }
        if (empty($data['meta_description'])) {
            if (! empty($data['excerpt'])) {
                $data['meta_description'] = Str::limit(strip_tags($data['excerpt']), 160);
            } elseif (! empty($data['content'])) {
                $data['meta_description'] = Str::limit(strip_tags($data['content']), 160);
            }
        }
        if (empty($data['canonical_url']) && ! empty($data['slug'])) {
            $data['canonical_url'] = url('/artikel/' . $data['slug']);
        }
        if (empty($data['og_image'])) {
            $data['og_image'] = $data['thumbnail'] ?? $article->thumbnail;
        }

        // Clean up removed embedded images in content
        $this->cleanupRemovedEmbeddedImages($article->content, $data['content'] ?? null);

        return $this->repository->update($article, $data);
    }

    /**
     * Delete article.
     */
    public function delete(Article $article): bool
    {
        if ($article->thumbnail) {
            $this->deleteWebp($article->thumbnail);
        }

        $this->deleteAllEmbeddedImages($article->content);

        return (bool) $this->repository->delete($article);
    }

    /**
     * Upload editor embedded image file.
     */
    public function uploadEditorImage(UploadedFile $file): array
    {
        $path = $this->uploadWebp(
            file: $file,
            directory: 'uploads/editor',
            quality: 85,
            maxWidth: 1200
        );

        return [
            'url' => asset('storage/' . $path),
            'path' => $path,
        ];
    }

    protected function cleanupRemovedEmbeddedImages(?string $oldHtml, ?string $newHtml): void
    {
        if (empty($oldHtml)) {
            return;
        }

        $oldImages = $this->extractImageUrls($oldHtml);
        $newImages = $this->extractImageUrls($newHtml ?? '');

        $removedImages = array_diff($oldImages, $newImages);
        foreach ($removedImages as $imgUrl) {
            delete_webp_image($imgUrl);
        }
    }

    protected function deleteAllEmbeddedImages(?string $html): void
    {
        if (empty($html)) {
            return;
        }

        $images = $this->extractImageUrls($html);
        foreach ($images as $imgUrl) {
            delete_webp_image($imgUrl);
        }
    }

    protected function extractImageUrls(string $html): array
    {
        if (empty($html)) {
            return [];
        }

        preg_match_all('/<img[^>]+src=["\']([^"\']+)["\']/i', $html, $matches);
        return array_unique($matches[1] ?? []);
    }
}

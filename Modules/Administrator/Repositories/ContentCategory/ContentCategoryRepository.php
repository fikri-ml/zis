<?php

namespace Modules\Administrator\Repositories\ContentCategory;

use App\Models\ContentCategory;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ContentCategoryRepository
{
    /**
     * Get paginated content categories with optional search and type filter.
     */
    public function getPaginated(?string $search = '', ?string $type = '', int $perPage = 10): LengthAwarePaginator
    {
        $search = $search ?? '';
        $type = $type ?? '';
        $query = ContentCategory::query();

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (!empty($type)) {
            $query->where('type', $type);
        }

        return $query->orderBy('type', 'asc')
            ->orderBy('order', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Find ContentCategory by ID.
     */
    public function findById(string $id): ?ContentCategory
    {
        return ContentCategory::find($id);
    }

    /**
     * Create a new ContentCategory.
     */
    public function create(array $data): ContentCategory
    {
        return ContentCategory::create($data);
    }

    /**
     * Update an existing ContentCategory.
     */
    public function update(ContentCategory $contentCategory, array $data): bool
    {
        return $contentCategory->update($data);
    }

    /**
     * Delete a ContentCategory.
     */
    public function delete(ContentCategory $contentCategory): bool
    {
        return $contentCategory->delete();
    }
}

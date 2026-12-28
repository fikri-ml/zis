<?php

namespace Modules\Administrator\Services\Faq;

use App\Models\Faq;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Administrator\Repositories\Faq\FaqRepository;

class FaqService
{
    public function __construct(
        protected FaqRepository $repository
    ) {}

    /**
     * Get paginated FAQ items.
     */
    public function list(array $filters = []): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    /**
     * Get unique category tags.
     */
    public function getCategoryTags(): array
    {
        return $this->repository->getCategoryTags();
    }

    /**
     * Store a new FAQ item.
     */
    public function store(array $data, ?User $user = null): Faq
    {
        if (empty($data['created_by_user_id']) && $user) {
            $data['created_by_user_id'] = $user->id;
        }

        $data['sort_order'] = isset($data['sort_order']) ? (int) $data['sort_order'] : 0;
        $data['is_active'] = isset($data['is_active']) ? (bool) $data['is_active'] : true;

        if (isset($data['category'])) {
            $data['category'] = $this->formatCategoryTags($data['category']);
        }

        return $this->repository->create($data);
    }

    /**
     * Update an existing FAQ item.
     */
    public function update(Faq $faq, array $data): bool
    {
        if (isset($data['sort_order'])) {
            $data['sort_order'] = (int) $data['sort_order'];
        }

        if (isset($data['is_active'])) {
            $data['is_active'] = (bool) $data['is_active'];
        }

        if (array_key_exists('category', $data)) {
            $data['category'] = $this->formatCategoryTags($data['category']);
        }

        return $this->repository->update($faq, $data);
    }

    /**
     * Format category tags into a clean array.
     */
    protected function formatCategoryTags(mixed $category): ?array
    {
        if (empty($category)) {
            return null;
        }

        if (is_string($category)) {
            $decoded = json_decode($category, true);
            if (is_array($decoded)) {
                $category = $decoded;
            } else {
                $category = explode(',', $category);
            }
        }

        if (is_array($category)) {
            $cleaned = array_values(array_unique(array_filter(array_map('trim', $category))));
            return !empty($cleaned) ? $cleaned : null;
        }

        return null;
    }

    /**
     * Delete an FAQ item.
     */
    public function delete(Faq $faq): bool
    {
        return $this->repository->delete($faq);
    }
}

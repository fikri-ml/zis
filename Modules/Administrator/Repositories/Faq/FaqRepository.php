<?php

namespace Modules\Administrator\Repositories\Faq;

use App\Models\Faq;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class FaqRepository
{
    /**
     * Get paginated FAQ list with filtering.
     */
    public function getPaginated(array $filters = []): LengthAwarePaginator
    {
        $search = $filters['search'] ?? null;
        $categoryTag = $filters['category'] ?? null;
        $status = $filters['status'] ?? null;
        $perPage = (int) ($filters['per_page'] ?? 10);

        return Faq::with(['creator'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('question', 'like', "%{$search}%")
                        ->orWhere('answer', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->when($categoryTag && $categoryTag !== 'All', function ($query) use ($categoryTag) {
                $query->where(function ($q) use ($categoryTag) {
                    $q->whereJsonContains('category', $categoryTag)
                        ->orWhere('category', 'like', "%\"{$categoryTag}\"%")
                        ->orWhere('category', 'like', "%{$categoryTag}%");
                });
            })
            ->when($status !== null && $status !== '' && $status !== 'All', function ($query) use ($status) {
                $isActive = ($status === '1' || $status === 'active' || $status === true);
                $query->where('is_active', $isActive);
            })
            ->orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Get distinct category tags.
     */
    public function getCategoryTags(): array
    {
        $all = Faq::whereNotNull('category')->pluck('category');
        $tags = [];
        foreach ($all as $item) {
            if (is_array($item)) {
                foreach ($item as $t) {
                    if ($t && is_string($t)) {
                        $tags[] = trim($t);
                    }
                }
            } elseif (is_string($item)) {
                $decoded = json_decode($item, true);
                if (is_array($decoded)) {
                    foreach ($decoded as $t) {
                        if ($t && is_string($t)) {
                            $tags[] = trim($t);
                        }
                    }
                } elseif (trim($item) !== '') {
                    $tags[] = trim($item);
                }
            }
        }

        return array_values(array_unique(array_filter($tags)));
    }

    /**
     * Find FAQ by ID.
     */
    public function findById(string $id): ?Faq
    {
        return Faq::find($id);
    }

    /**
     * Create new FAQ.
     */
    public function create(array $data): Faq
    {
        return Faq::create($data);
    }

    /**
     * Update existing FAQ.
     */
    public function update(Faq $faq, array $data): bool
    {
        return $faq->update($data);
    }

    /**
     * Delete FAQ.
     */
    public function delete(Faq $faq): bool
    {
        return $faq->delete();
    }
}

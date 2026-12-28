<?php

namespace Modules\Administrator\Repositories\FundCategory;

use App\Models\FundCategory;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class FundCategoryRepository
{
    /**
     * Get paginated fund categories with filters & relationships.
     *
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = FundCategory::with(['fundType']);

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('fundType', function ($ftq) use ($search) {
                        $ftq->where('id', 'like', "%{$search}%")->orWhere('name', 'like', "%{$search}%");
                    });
            });
        }

        if (! empty($filters['fund_type_id'])) {
            $query->where('fund_type_id', $filters['fund_type_id']);
        }

        if (isset($filters['is_active']) && $filters['is_active'] !== '') {
            $query->where('is_active', filter_var($filters['is_active'], FILTER_VALIDATE_BOOLEAN));
        }

        return $query->latest()->paginate($perPage)->withQueryString();
    }

    /**
     * Find fund category by ID.
     */
    public function findById(string $id): ?FundCategory
    {
        return FundCategory::with(['fundType'])->find($id);
    }

    /**
     * Create new fund category.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): FundCategory
    {
        return FundCategory::create($data);
    }

    /**
     * Update existing fund category.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(FundCategory $fundCategory, array $data): bool
    {
        return $fundCategory->update($data);
    }

    /**
     * Delete fund category.
     */
    public function delete(FundCategory $fundCategory): ?bool
    {
        return $fundCategory->delete();
    }
}

<?php

namespace Modules\Administrator\Repositories\FundType;

use App\Models\FundType;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class FundTypeRepository
{
    /**
     * Get paginated fund types with filters.
     *
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = FundType::query();

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (isset($filters['active']) && $filters['active'] !== '') {
            $query->where('active', filter_var($filters['active'], FILTER_VALIDATE_BOOLEAN));
        }

        return $query->latest()->paginate($perPage)->withQueryString();
    }

    /**
     * Find fund type by ID.
     */
    public function findById(string $id): ?FundType
    {
        return FundType::find($id);
    }

    /**
     * Create new fund type.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): FundType
    {
        return FundType::create($data);
    }

    /**
     * Update existing fund type.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(FundType $fundType, array $data): bool
    {
        return $fundType->update($data);
    }

    /**
     * Delete fund type.
     */
    public function delete(FundType $fundType): ?bool
    {
        return $fundType->delete();
    }
}

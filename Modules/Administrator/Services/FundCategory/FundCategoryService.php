<?php

namespace Modules\Administrator\Services\FundCategory;

use App\Models\FundCategory;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Administrator\Repositories\FundCategory\FundCategoryRepository;

class FundCategoryService
{
    public function __construct(
        protected FundCategoryRepository $fundCategoryRepository
    ) {}

    /**
     * List fund categories with pagination and filtering.
     *
     * @param  array<string, mixed>  $filters
     */
    public function list(array $filters = []): LengthAwarePaginator
    {
        $perPage = isset($filters['per_page']) && is_numeric($filters['per_page']) ? (int) $filters['per_page'] : 10;
        return $this->fundCategoryRepository->getPaginated($filters, $perPage);
    }

    /**
     * Store new fund category.
     *
     * @param  array<string, mixed>  $data
     */
    public function store(array $data): FundCategory
    {
        if (empty($data['id']) && !empty($data['name'])) {
            $data['id'] = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::slug($data['name'], '_'));
        }
        $data['is_active'] = isset($data['is_active']) ? (bool) $data['is_active'] : true;
        return $this->fundCategoryRepository->create($data);
    }

    /**
     * Update existing fund category.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(FundCategory $fundCategory, array $data): bool
    {
        if (isset($data['is_active'])) {
            $data['is_active'] = (bool) $data['is_active'];
        }
        return $this->fundCategoryRepository->update($fundCategory, $data);
    }

    /**
     * Delete fund category.
     */
    public function delete(FundCategory $fundCategory): ?bool
    {
        return $this->fundCategoryRepository->delete($fundCategory);
    }
}

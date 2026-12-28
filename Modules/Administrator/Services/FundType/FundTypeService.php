<?php

namespace Modules\Administrator\Services\FundType;

use App\Models\FundType;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Administrator\Repositories\FundType\FundTypeRepository;

class FundTypeService
{
    public function __construct(
        protected FundTypeRepository $fundTypeRepository
    ) {}

    /**
     * List fund types with pagination and filtering.
     *
     * @param  array<string, mixed>  $filters
     */
    public function list(array $filters = []): LengthAwarePaginator
    {
        $perPage = isset($filters['per_page']) && is_numeric($filters['per_page']) ? (int) $filters['per_page'] : 10;
        return $this->fundTypeRepository->getPaginated($filters, $perPage);
    }

    /**
     * Store new fund type.
     *
     * @param  array<string, mixed>  $data
     */
    public function store(array $data): FundType
    {
        if (empty($data['id']) && !empty($data['name'])) {
            $data['id'] = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::slug($data['name'], '_'));
        }
        $data['active'] = isset($data['active']) ? (bool) $data['active'] : true;
        return $this->fundTypeRepository->create($data);
    }

    /**
     * Update existing fund type.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(FundType $fundType, array $data): bool
    {
        if (isset($data['active'])) {
            $data['active'] = (bool) $data['active'];
        }
        return $this->fundTypeRepository->update($fundType, $data);
    }

    /**
     * Delete fund type.
     */
    public function delete(FundType $fundType): ?bool
    {
        return $this->fundTypeRepository->delete($fundType);
    }
}

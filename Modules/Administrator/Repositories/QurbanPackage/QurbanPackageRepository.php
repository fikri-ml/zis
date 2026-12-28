<?php

namespace Modules\Administrator\Repositories\QurbanPackage;

use App\Models\Campaign;
use App\Models\FundCategory;
use App\Models\QurbanPackage;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class QurbanPackageRepository
{
    /**
     * Get paginated qurban packages list.
     */
    public function getPaginated(array $filters = []): LengthAwarePaginator
    {
        $search = $filters['search'] ?? null;
        $animalType = $filters['animal_type'] ?? null;
        $isActive = $filters['is_active'] ?? null;
        $perPage = (int) ($filters['per_page'] ?? 10);

        return QurbanPackage::with(['campaign', 'fundCategory'])
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('target_location', 'like', "%{$search}%")
                    ->orWhere('weight_range', 'like', "%{$search}%");
            })
            ->when($animalType && $animalType !== 'All', function ($query) use ($animalType) {
                $query->where('animal_type', $animalType);
            })
            ->when($isActive !== null, function ($query) use ($isActive) {
                $query->where('is_active', filter_var($isActive, FILTER_VALIDATE_BOOLEAN));
            })
            ->orderBy('id', 'desc')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Get active qurban campaigns for dropdown.
     */
    public function getQurbanCampaigns(): Collection
    {
        return Campaign::where('status', 'PUBLISHED')
            ->whereHas('fundCategory', function ($query) {
                $query->where('fund_type_id', 'QURBAN');
            })
            ->with('fundCategory')
            ->select('id', 'title', 'slug', 'fund_category_id')
            ->orderBy('title', 'asc')
            ->get();
    }

    /**
     * Get active fund categories for dropdown.
     */
    public function getFundCategories(): Collection
    {
        return FundCategory::where('is_active', true)
            ->where('fund_type_id', 'QURBAN')
            ->select('id', 'name', 'fund_type_id')
            ->orderBy('name', 'asc')
            ->get();
    }

    /**
     * Find by ID.
     */
    public function findById(string $id): ?QurbanPackage
    {
        return QurbanPackage::with(['campaign', 'fundCategory'])->find($id);
    }

    /**
     * Create package.
     */
    public function create(array $data): QurbanPackage
    {
        return QurbanPackage::create($data);
    }

    /**
     * Update package.
     */
    public function update(QurbanPackage $package, array $data): bool
    {
        return $package->update($data);
    }

    /**
     * Delete package.
     */
    public function delete(QurbanPackage $package): ?bool
    {
        return $package->delete();
    }
}

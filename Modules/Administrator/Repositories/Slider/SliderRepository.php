<?php

namespace Modules\Administrator\Repositories\Slider;

use App\Models\Slider;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class SliderRepository
{
    /**
     * Get paginated sliders with search filter.
     */
    public function getPaginated(array $filters = []): LengthAwarePaginator
    {
        $search = $filters['search'] ?? null;
        $isActive = $filters['is_active'] ?? null;
        $perPage = (int) ($filters['per_page'] ?? 10);

        return Slider::query()
            ->when($search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('caption', 'like', "%{$search}%");
            })
            ->when($isActive !== null, function ($query) use ($isActive) {
                $query->where('is_active', filter_var($isActive, FILTER_VALIDATE_BOOLEAN));
            })
            ->orderBy('order', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Find slider by ID.
     */
    public function findById(int $id): ?Slider
    {
        return Slider::find($id);
    }

    /**
     * Create new slider.
     */
    public function create(array $data): Slider
    {
        return Slider::create($data);
    }

    /**
     * Update existing slider.
     */
    public function update(Slider $slider, array $data): bool
    {
        return $slider->update($data);
    }

    /**
     * Delete slider.
     */
    public function delete(Slider $slider): ?bool
    {
        return $slider->delete();
    }
}

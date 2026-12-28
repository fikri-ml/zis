<?php

namespace Modules\Administrator\Services\Slider;

use App\Models\Slider;
use App\Traits\HasWebpUploads;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Modules\Administrator\Repositories\Slider\SliderRepository;

class SliderService
{
    use HasWebpUploads;

    public function __construct(
        protected SliderRepository $repository
    ) {}

    /**
     * Get paginated slider list.
     */
    public function list(array $filters = []): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    /**
     * Store a new slider.
     */
    public function store(array $data): Slider
    {
        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $data['image'] = $this->uploadWebp(
                file: $data['image'],
                directory: 'uploads/sliders',
                quality: 85,
                maxWidth: 1200
            );
        } else {
            unset($data['image']);
        }

        $data['order'] = $data['order'] ?? 0;
        $data['is_active'] = isset($data['is_active']) ? (bool) $data['is_active'] : true;

        return $this->repository->create($data);
    }

    /**
     * Update an existing slider.
     */
    public function update(Slider $slider, array $data): bool
    {
        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            // Delete old WebP image file if present
            if ($slider->image) {
                $this->deleteWebp($slider->image);
            }

            $data['image'] = $this->uploadWebp(
                file: $data['image'],
                directory: 'uploads/sliders',
                quality: 85,
                maxWidth: 1200
            );
        } elseif (array_key_exists('image', $data) && ($data['image'] === null || $data['image'] === '' || $data['image'] === 'null')) {
            if ($slider->image) {
                $this->deleteWebp($slider->image);
            }
            $data['image'] = null;
        } else {
            unset($data['image']);
        }

        if (isset($data['is_active'])) {
            $data['is_active'] = (bool) $data['is_active'];
        }

        return $this->repository->update($slider, $data);
    }

    /**
     * Delete a slider.
     */
    public function delete(Slider $slider): bool
    {
        if ($slider->image) {
            $this->deleteWebp($slider->image);
        }

        return (bool) $this->repository->delete($slider);
    }
}

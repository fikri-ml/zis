<?php

namespace Modules\Administrator\Services\ContentCategory;

use App\Models\ContentCategory;
use App\Services\ImageService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ContentCategoryService
{
    public function __construct(
        protected \Modules\Administrator\Repositories\ContentCategory\ContentCategoryRepository $repository,
        protected ImageService $imageService
    ) {}

    public function getPaginatedCategories(?string $search = '', ?string $type = '', int $perPage = 10): LengthAwarePaginator
    {
        $search = $search ?? '';
        $type = $type ?? '';
        return $this->repository->getPaginated($search, $type, $perPage);
    }

    public function createCategory(array $data): ContentCategory
    {
        if (empty($data['slug']) && !empty($data['name'])) {
            $data['slug'] = \Illuminate\Support\Str::slug($data['name']);
        }
        if (!isset($data['is_active'])) {
            $data['is_active'] = true;
        }

        if (isset($data['icon']) && $data['icon'] instanceof \Illuminate\Http\UploadedFile) {
            $data['icon'] = $this->imageService->convertToWebp(
                file: $data['icon'],
                directory: 'uploads/content_categories',
                quality: 85,
                maxWidth: 400
            );
        }

        return $this->repository->create($data);
    }

    public function updateCategory(ContentCategory $category, array $data): bool
    {
        if (empty($data['slug']) && !empty($data['name'])) {
            $data['slug'] = \Illuminate\Support\Str::slug($data['name']);
        }

        if (isset($data['icon']) && $data['icon'] instanceof \Illuminate\Http\UploadedFile) {
            if (!empty($category->icon) && !str_starts_with($category->icon, 'ki-')) {
                $this->imageService->deleteImage($category->icon);
            }
            $data['icon'] = $this->imageService->convertToWebp(
                file: $data['icon'],
                directory: 'uploads/content_categories',
                quality: 85,
                maxWidth: 400
            );
        } elseif (array_key_exists('icon', $data) && is_null($data['icon'])) {
            if (!empty($category->icon) && !str_starts_with($category->icon, 'ki-')) {
                $this->imageService->deleteImage($category->icon);
            }
        }

        return $this->repository->update($category, $data);
    }

    public function deleteCategory(ContentCategory $category): bool
    {
        if (!empty($category->icon) && !str_starts_with($category->icon, 'ki-')) {
            $this->imageService->deleteImage($category->icon);
        }

        return $this->repository->delete($category);
    }
}

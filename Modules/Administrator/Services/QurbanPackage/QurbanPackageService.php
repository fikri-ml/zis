<?php

namespace Modules\Administrator\Services\QurbanPackage;

use App\Models\QurbanPackage;
use App\Traits\HasWebpUploads;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Modules\Administrator\Repositories\QurbanPackage\QurbanPackageRepository;

class QurbanPackageService
{
    use HasWebpUploads;

    public function __construct(
        protected QurbanPackageRepository $repository
    ) {}

    /**
     * Get paginated qurban packages.
     */
    public function list(array $filters = []): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    /**
     * Get qurban campaigns list for dropdown.
     */
    public function getQurbanCampaigns(): Collection
    {
        return $this->repository->getQurbanCampaigns();
    }

    /**
     * Get active fund categories list for dropdown.
     */
    public function getFundCategories(): Collection
    {
        return $this->repository->getFundCategories();
    }

    /**
     * Store new qurban package.
     */
    public function store(array $data): QurbanPackage
    {
        if (empty($data['slug']) && ! empty($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $data['image'] = $this->uploadWebp(
                file: $data['image'],
                directory: 'uploads/qurban-packages',
                quality: 85,
                maxWidth: 1200
            );
        } else {
            unset($data['image']);
        }

        // Set default capacity based on animal type if not set
        if (empty($data['max_capacity'])) {
            $data['max_capacity'] = ($data['animal_type'] ?? '') === 'SAPI_KOLEKTIF' ? 7 : 1;
        }

        $data['operational_fee'] = $data['operational_fee'] ?? 0;
        $data['stock'] = $data['stock'] ?? 0;
        $data['is_active'] = isset($data['is_active']) ? (bool) $data['is_active'] : true;

        return $this->repository->create($data);
    }

    /**
     * Update qurban package.
     */
    public function update(QurbanPackage $package, array $data): bool
    {
        if (empty($data['slug']) && ! empty($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            if ($package->image) {
                $this->deleteWebp($package->image);
            }

            $data['image'] = $this->uploadWebp(
                file: $data['image'],
                directory: 'uploads/qurban-packages',
                quality: 85,
                maxWidth: 1200
            );
        } elseif (array_key_exists('image', $data) && (is_null($data['image']) || $data['image'] === '' || $data['image'] === 'null')) {
            if ($package->image) {
                $this->deleteWebp($package->image);
            }
            $data['image'] = null;
        } else {
            unset($data['image']);
        }

        if (isset($data['is_active'])) {
            $data['is_active'] = (bool) $data['is_active'];
        }

        // Clean up removed embedded images in description & short_description
        $this->cleanupRemovedEmbeddedImages($package->description, $data['description'] ?? null);
        $this->cleanupRemovedEmbeddedImages($package->short_description, $data['short_description'] ?? null);

        return $this->repository->update($package, $data);
    }

    /**
     * Delete qurban package.
     */
    public function delete(QurbanPackage $package): bool
    {
        if ($package->image) {
            $this->deleteWebp($package->image);
        }

        $this->deleteAllEmbeddedImages($package->description);
        $this->deleteAllEmbeddedImages($package->short_description);

        return (bool) $this->repository->delete($package);
    }

    protected function cleanupRemovedEmbeddedImages(?string $oldHtml, ?string $newHtml): void
    {
        if (empty($oldHtml)) {
            return;
        }

        $oldImages = $this->extractImageUrls($oldHtml);
        $newImages = $this->extractImageUrls($newHtml ?? '');

        $removedImages = array_diff($oldImages, $newImages);
        foreach ($removedImages as $imgUrl) {
            delete_webp_image($imgUrl);
        }
    }

    protected function deleteAllEmbeddedImages(?string $html): void
    {
        if (empty($html)) {
            return;
        }

        $images = $this->extractImageUrls($html);
        foreach ($images as $imgUrl) {
            delete_webp_image($imgUrl);
        }
    }

    protected function extractImageUrls(string $html): array
    {
        if (empty($html)) {
            return [];
        }

        preg_match_all('/<img[^>]+src=["\']([^"\']+)["\']/i', $html, $matches);
        return array_unique($matches[1] ?? []);
    }
}

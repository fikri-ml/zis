<?php

namespace Modules\Administrator\Services\Campaign;

use App\Models\Campaign;
use App\Services\ImageService;
use App\Traits\HasWebpUploads;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Modules\Administrator\Repositories\Campaign\CampaignRepository;

class CampaignService
{
    use HasWebpUploads;

    public function __construct(
        protected CampaignRepository $repository,
        protected ImageService $imageService
    ) {}

    public function getPaginatedCampaigns(?string $search = '', ?string $status = '', ?string $type = '', int $perPage = 10): LengthAwarePaginator
    {
        return $this->repository->getPaginated($search ?? '', $status ?? '', $type ?? '', $perPage);
    }

    public function getSedekahFundCategories(): Collection
    {
        return $this->repository->getSedekahFundCategories();
    }

    public function getCampaignContentCategories(): Collection
    {
        return $this->repository->getCampaignContentCategories();
    }

    public function uploadEditorImage(UploadedFile $file): array
    {
        $path = $this->uploadWebp(
            file: $file,
            directory: 'uploads/editor',
            quality: 85,
            maxWidth: 1200
        );

        return [
            'url' => asset('storage/' . $path),
            'path' => $path,
        ];
    }

    public function createCampaign(array $data): Campaign
    {
        if (empty($data['slug']) && !empty($data['title'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        // Handle campaign_type logic
        if (isset($data['campaign_type']) && $data['campaign_type'] === 'OPEN_GOAL') {
            $data['end_date'] = null;
        }

        // Handle thumbnail upload
        if (isset($data['thumbnail']) && $data['thumbnail'] instanceof UploadedFile) {
            $data['thumbnail'] = convert_to_webp(
                file: $data['thumbnail'],
                directory: 'uploads/campaigns',
                quality: 85,
                maxWidth: 1200
            );
        }

        return $this->repository->create($data);
    }

    public function updateCampaign(Campaign $campaign, array $data): bool
    {
        if (empty($data['slug']) && !empty($data['title'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        // Handle campaign_type logic
        if (isset($data['campaign_type']) && $data['campaign_type'] === 'OPEN_GOAL') {
            $data['end_date'] = null;
        }

        // Handle thumbnail upload
        if (isset($data['thumbnail']) && $data['thumbnail'] instanceof UploadedFile) {
            if (!empty($campaign->thumbnail)) {
                delete_webp_image($campaign->thumbnail);
            }
            $data['thumbnail'] = convert_to_webp(
                file: $data['thumbnail'],
                directory: 'uploads/campaigns',
                quality: 85,
                maxWidth: 1200
            );
        } elseif (array_key_exists('thumbnail', $data) && is_null($data['thumbnail'])) {
            if (!empty($campaign->thumbnail)) {
                delete_webp_image($campaign->thumbnail);
            }
        }

        // Clean up removed editor images in story & description
        $this->cleanupRemovedEmbeddedImages($campaign->story, $data['story'] ?? null);
        $this->cleanupRemovedEmbeddedImages($campaign->description, $data['description'] ?? null);

        return $this->repository->update($campaign, $data);
    }

    public function deleteCampaign(Campaign $campaign): bool
    {
        if (!empty($campaign->thumbnail)) {
            delete_webp_image($campaign->thumbnail);
        }

        $this->deleteAllEmbeddedImages($campaign->story);
        $this->deleteAllEmbeddedImages($campaign->description);

        return $this->repository->delete($campaign);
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

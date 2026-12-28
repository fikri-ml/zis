<?php

namespace Modules\Administrator\Repositories\Campaign;

use App\Models\Campaign;
use App\Models\ContentCategory;
use App\Models\FundCategory;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class CampaignRepository
{
    public function getPaginated(?string $search = '', ?string $status = '', ?string $type = '', int $perPage = 10): LengthAwarePaginator
    {
        $query = Campaign::with(['fundCategory', 'contentCategory'])
            ->latest();

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (!empty($status) && $status !== 'All') {
            $query->where('status', $status);
        }

        if (!empty($type) && $type !== 'All') {
            $query->where('campaign_type', $type);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function findById(string $id): ?Campaign
    {
        return Campaign::with(['fundCategory', 'contentCategory'])->find($id);
    }

    public function create(array $data): Campaign
    {
        return Campaign::create($data);
    }

    public function update(Campaign $campaign, array $data): bool
    {
        return $campaign->update($data);
    }

    public function delete(Campaign $campaign): bool
    {
        return $campaign->delete();
    }

    public function getSedekahFundCategories(): Collection
    {
        return FundCategory::where('is_active', true)
            ->where('fund_type_id', 'SEDEKAH')
            ->select('id', 'name', 'fund_type_id')
            ->get();
    }

    public function getCampaignContentCategories(): Collection
    {
        return ContentCategory::where('is_active', true)
            ->where('type', 'campaign')
            ->select('id', 'name', 'slug', 'type')
            ->get();
    }
}

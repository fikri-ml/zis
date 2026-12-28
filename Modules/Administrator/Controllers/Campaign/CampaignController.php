<?php

namespace Modules\Administrator\Controllers\Campaign;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Administrator\Requests\Campaign\CampaignStoreRequest;
use Modules\Administrator\Requests\Campaign\CampaignUpdateRequest;
use Modules\Administrator\Requests\Campaign\CampaignUploadEditorImageRequest;
use Modules\Administrator\Services\Campaign\CampaignService;

class CampaignController extends Controller
{
    public function __construct(
        protected CampaignService $service
    ) {}

    /**
     * Upload embedded image for rich text editor.
     */
    public function uploadEditorImage(CampaignUploadEditorImageRequest $request): JsonResponse
    {
        $result = $this->service->uploadEditorImage($request->file('image'));

        return response()->json($result);
    }

    /**
     * Display listing of campaigns.
     */
    public function index(Request $request): Response
    {
        $search = $request->input('search', '');
        $status = $request->input('status', 'All');
        $type = $request->input('type', 'All');
        $perPage = (int) $request->input('per_page', 10);

        $campaigns = $this->service->getPaginatedCampaigns($search, $status, $type, $perPage);
        $fundCategories = $this->service->getSedekahFundCategories();
        $contentCategories = $this->service->getCampaignContentCategories();

        return Inertia::render('Admin/Fundraising/Campaigns', [
            'campaigns' => $campaigns,
            'fundCategories' => $fundCategories,
            'contentCategories' => $contentCategories,
            'filters' => [
                'search' => $search,
                'status' => $status,
                'type' => $type,
                'per_page' => $perPage,
            ],
        ]);
    }

    /**
     * Store a new campaign.
     */
    public function store(CampaignStoreRequest $request): RedirectResponse
    {
        $this->service->createCampaign($request->validated());

        return redirect()->back()->with('success', 'Campaign donasi berhasil dibuat!');
    }

    /**
     * Update an existing campaign.
     */
    public function update(CampaignUpdateRequest $request, Campaign $campaign): RedirectResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail');
        } elseif ($request->input('thumbnail') === null || $request->input('thumbnail') === '' || $request->input('thumbnail') === 'null') {
            $validated['thumbnail'] = null;
        } else {
            unset($validated['thumbnail']);
        }

        $this->service->updateCampaign($campaign, $validated);

        return redirect()->back()->with('success', 'Data campaign donasi berhasil diperbarui!');
    }

    /**
     * Delete a campaign.
     */
    public function destroy(Campaign $campaign): RedirectResponse
    {
        $this->service->deleteCampaign($campaign);

        return redirect()->back()->with('success', 'Campaign donasi berhasil dihapus!');
    }
}

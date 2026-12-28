<?php

namespace Modules\Administrator\Controllers\QurbanPackage;

use App\Http\Controllers\Controller;
use App\Models\QurbanPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Administrator\Requests\QurbanPackage\QurbanPackageStoreRequest;
use Modules\Administrator\Requests\QurbanPackage\QurbanPackageUpdateRequest;
use Modules\Administrator\Services\QurbanPackage\QurbanPackageService;

class QurbanPackageController extends Controller
{
    public function __construct(
        protected QurbanPackageService $qurbanPackageService
    ) {}

    /**
     * Display listing of qurban packages.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin() && ! $user->hasPermissionTo('qurban-packages.view') && ! $user->hasPermissionTo('qurban-packages.read')) {
            abort(403, 'Anda tidak memiliki hak akses (qurban-packages.view) untuk mengelola Paket Qurban.');
        }

        $filters = $request->only('search', 'animal_type', 'is_active', 'per_page');
        $qurbanPackages = $this->qurbanPackageService->list($filters);
        $campaigns = $this->qurbanPackageService->getQurbanCampaigns();
        $fundCategories = $this->qurbanPackageService->getFundCategories();

        return Inertia::render('Admin/QurbanPackages/Index', [
            'qurbanPackages' => $qurbanPackages,
            'campaigns' => $campaigns,
            'fundCategories' => $fundCategories,
            'filters' => $filters,
        ]);
    }

    /**
     * Store new qurban package.
     */
    public function store(QurbanPackageStoreRequest $request): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin() && ! $user->hasPermissionTo('qurban-packages.create')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki hak akses (qurban-packages.create) untuk menambah paket qurban baru.');
        }

        $this->qurbanPackageService->store($request->validated());

        return redirect()->back()->with('success', 'Paket Qurban berhasil ditambahkan.');
    }

    /**
     * Update existing qurban package.
     */
    public function update(QurbanPackageUpdateRequest $request, QurbanPackage $qurbanPackage): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin() && ! $user->hasPermissionTo('qurban-packages.edit') && ! $user->hasPermissionTo('qurban-packages.update')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki hak akses (qurban-packages.edit) untuk mengubah paket qurban.');
        }

        $this->qurbanPackageService->update($qurbanPackage, $request->validated());

        return redirect()->back()->with('success', 'Paket Qurban berhasil diperbarui.');
    }

    /**
     * Delete qurban package.
     */
    public function destroy(Request $request, QurbanPackage $qurbanPackage): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin() && ! $user->hasPermissionTo('qurban-packages.delete')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki hak akses (qurban-packages.delete) untuk menghapus paket qurban.');
        }

        $this->qurbanPackageService->delete($qurbanPackage);

        return redirect()->back()->with('success', 'Paket Qurban berhasil dihapus.');
    }
}

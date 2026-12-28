<?php

namespace Modules\Administrator\Controllers\FundCategory;

use App\Http\Controllers\Controller;
use App\Models\FundCategory;
use App\Models\FundType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Administrator\Requests\FundCategory\FundCategoryStoreRequest;
use Modules\Administrator\Requests\FundCategory\FundCategoryUpdateRequest;
use Modules\Administrator\Services\FundCategory\FundCategoryService;

class FundCategoryController extends Controller
{
    public function __construct(
        protected FundCategoryService $fundCategoryService
    ) {}

    /**
     * Display listing of fund categories.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin() && ! $user->hasPermissionTo('fund-categories.view')) {
            abort(403, 'Anda tidak memiliki hak akses (fund-categories.view) untuk mengelola Kategori Dana.');
        }

        $filters = $request->only('search', 'fund_type_id', 'is_active', 'per_page');
        $fundCategories = $this->fundCategoryService->list($filters);

        // Fetch all active fund types for select dropdowns
        $fundTypes = FundType::where('active', true)->orderBy('name', 'asc')->get(['id', 'name']);

        return Inertia::render('Admin/FundCategories/Index', [
            'fundCategories' => $fundCategories,
            'filters' => $filters,
            'fundTypes' => $fundTypes,
        ]);
    }

    /**
     * Store new fund category.
     */
    public function store(FundCategoryStoreRequest $request): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin() && ! $user->hasPermissionTo('fund-categories.create')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki hak akses (fund-categories.create) untuk menambah kategori dana baru.');
        }

        $this->fundCategoryService->store($request->validated());

        return redirect()->back()->with('success', 'Kategori Dana berhasil ditambahkan.');
    }

    /**
     * Update existing fund category.
     */
    public function update(FundCategoryUpdateRequest $request, FundCategory $fundCategory): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin() && ! $user->hasPermissionTo('fund-categories.edit')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki hak akses (fund-categories.edit) untuk mengubah kategori dana.');
        }

        $this->fundCategoryService->update($fundCategory, $request->validated());

        return redirect()->back()->with('success', 'Kategori Dana berhasil diperbarui.');
    }

    /**
     * Delete fund category.
     */
    public function destroy(Request $request, FundCategory $fundCategory): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin() && ! $user->hasPermissionTo('fund-categories.delete')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki hak akses (fund-categories.delete) untuk menghapus kategori dana.');
        }

        $this->fundCategoryService->delete($fundCategory);

        return redirect()->back()->with('success', 'Kategori Dana berhasil dihapus.');
    }
}

<?php

namespace Modules\Administrator\Controllers\FundType;

use App\Http\Controllers\Controller;
use App\Models\FundType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Administrator\Requests\FundType\FundTypeStoreRequest;
use Modules\Administrator\Requests\FundType\FundTypeUpdateRequest;
use Modules\Administrator\Services\FundType\FundTypeService;

class FundTypeController extends Controller
{
    public function __construct(
        protected FundTypeService $fundTypeService
    ) {}

    /**
     * Display listing of fund types.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin() && ! $user->hasPermissionTo('fund-types.view')) {
            abort(403, 'Anda tidak memiliki hak akses (fund-types.view) untuk mengelola Jenis Dana.');
        }

        $filters = $request->only('search', 'active', 'per_page');
        $fundTypes = $this->fundTypeService->list($filters);

        return Inertia::render('Admin/FundTypes/Index', [
            'fundTypes' => $fundTypes,
            'filters' => $filters,
        ]);
    }

    /**
     * Store new fund type.
     */
    public function store(FundTypeStoreRequest $request): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin() && ! $user->hasPermissionTo('fund-types.create')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki hak akses (fund-types.create) untuk menambah jenis dana baru.');
        }

        $this->fundTypeService->store($request->validated());

        return redirect()->back()->with('success', 'Jenis Dana berhasil ditambahkan.');
    }

    /**
     * Update existing fund type.
     */
    public function update(FundTypeUpdateRequest $request, FundType $fundType): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin() && ! $user->hasPermissionTo('fund-types.edit')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki hak akses (fund-types.edit) untuk mengubah jenis dana.');
        }

        $this->fundTypeService->update($fundType, $request->validated());

        return redirect()->back()->with('success', 'Jenis Dana berhasil diperbarui.');
    }

    /**
     * Delete fund type.
     */
    public function destroy(Request $request, FundType $fundType): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin() && ! $user->hasPermissionTo('fund-types.delete')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki hak akses (fund-types.delete) untuk menghapus jenis dana.');
        }

        $this->fundTypeService->delete($fundType);

        return redirect()->back()->with('success', 'Jenis Dana berhasil dihapus.');
    }
}

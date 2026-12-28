<?php

namespace Modules\Administrator\Controllers\ContentCategory;

use App\Http\Controllers\Controller;
use App\Models\ContentCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Administrator\Requests\ContentCategory\ContentCategoryStoreRequest;
use Modules\Administrator\Requests\ContentCategory\ContentCategoryUpdateRequest;
use Modules\Administrator\Services\ContentCategory\ContentCategoryService;

class ContentCategoryController extends Controller
{
    public function __construct(
        protected ContentCategoryService $service
    ) {}

    /**
     * Display a listing of content categories.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();
        if (!$user->is_superadmin && !$user->hasPermissionTo('content-categories.view') && !$user->hasPermissionTo('content-categories.read')) {
            abort(403, 'Anda tidak memiliki akses untuk melihat Kategori Konten.');
        }

        $search = (string) ($request->input('search') ?? '');
        $type = (string) ($request->input('type') ?? '');
        $perPage = (int) ($request->input('per_page') ?? 10);

        $categories = $this->service->getPaginatedCategories($search, $type, $perPage);
        $contentTypes = \App\Models\ContentType::orderBy('name', 'asc')->get();

        return Inertia::render('Admin/ContentCategories/Index', [
            'contentCategories' => $categories,
            'contentTypes' => $contentTypes,
            'filters' => [
                'search' => $search,
                'type' => $type,
                'per_page' => $perPage,
            ],
        ]);
    }

    /**
     * Store a newly created content category.
     */
    public function store(ContentCategoryStoreRequest $request): RedirectResponse
    {
        $user = $request->user();
        if (!$user->is_superadmin && !$user->hasPermissionTo('content-categories.create')) {
            abort(403, 'Anda tidak memiliki akses untuk menambah Kategori Konten.');
        }

        $this->service->createCategory($request->validated());

        return redirect()->back()->with('success', 'Kategori konten berhasil ditambahkan!');
    }

    /**
     * Update the specified content category.
     */
    public function update(ContentCategoryUpdateRequest $request, ContentCategory $contentCategory): RedirectResponse
    {
        $user = $request->user();
        if (!$user->is_superadmin && !$user->hasPermissionTo('content-categories.edit') && !$user->hasPermissionTo('content-categories.update')) {
            abort(403, 'Anda tidak memiliki akses untuk memperbarui Kategori Konten.');
        }

        $this->service->updateCategory($contentCategory, $request->validated());

        return redirect()->back()->with('success', 'Kategori konten berhasil diperbarui!');
    }

    /**
     * Remove the specified content category.
     */
    public function destroy(Request $request, ContentCategory $contentCategory): RedirectResponse
    {
        $user = $request->user();
        if (!$user->is_superadmin && !$user->hasPermissionTo('content-categories.delete')) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus Kategori Konten.');
        }

        $this->service->deleteCategory($contentCategory);

        return redirect()->back()->with('success', 'Kategori konten berhasil dihapus!');
    }
}

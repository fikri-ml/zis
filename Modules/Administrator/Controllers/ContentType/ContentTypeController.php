<?php

namespace Modules\Administrator\Controllers\ContentType;

use App\Http\Controllers\Controller;
use App\Models\ContentType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\Administrator\Requests\ContentType\ContentTypeStoreRequest;
use Modules\Administrator\Requests\ContentType\ContentTypeUpdateRequest;

class ContentTypeController extends Controller
{
    /**
     * Store a newly created content type.
     */
    public function store(ContentTypeStoreRequest $request): RedirectResponse
    {
        $user = $request->user();
        if (!$user->is_superadmin && !$user->hasPermissionTo('content-categories.create') && !$user->hasPermissionTo('content-categories.edit')) {
            abort(403, 'Anda tidak memiliki akses untuk menambah Tipe Modul.');
        }

        $data = $request->validated();
        if (!isset($data['is_active'])) {
            $data['is_active'] = true;
        }

        ContentType::create($data);

        return redirect()->back()->with('success', 'Tipe modul berhasil ditambahkan!');
    }

    /**
     * Update the specified content type.
     */
    public function update(ContentTypeUpdateRequest $request, ContentType $contentType): RedirectResponse
    {
        $user = $request->user();
        if (!$user->is_superadmin && !$user->hasPermissionTo('content-categories.edit') && !$user->hasPermissionTo('content-categories.update')) {
            abort(403, 'Anda tidak memiliki akses untuk memperbarui Tipe Modul.');
        }

        $contentType->update($request->validated());

        return redirect()->back()->with('success', 'Tipe modul berhasil diperbarui!');
    }

    /**
     * Remove the specified content type.
     */
    public function destroy(Request $request, ContentType $contentType): RedirectResponse
    {
        $user = $request->user();
        if (!$user->is_superadmin && !$user->hasPermissionTo('content-categories.delete')) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus Tipe Modul.');
        }

        $contentType->delete();

        return redirect()->back()->with('success', 'Tipe modul berhasil dihapus!');
    }
}

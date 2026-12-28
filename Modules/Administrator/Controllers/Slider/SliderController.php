<?php

namespace Modules\Administrator\Controllers\Slider;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Administrator\Requests\Slider\SliderStoreRequest;
use Modules\Administrator\Requests\Slider\SliderUpdateRequest;
use Modules\Administrator\Services\Slider\SliderService;

class SliderController extends Controller
{
    public function __construct(
        protected SliderService $sliderService
    ) {}

    /**
     * Display listing of sliders.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin() && ! $user->hasPermissionTo('sliders.view') && ! $user->hasPermissionTo('sliders.read')) {
            abort(403, 'Anda tidak memiliki hak akses (sliders.view) untuk mengelola Slider & Banner.');
        }

        $filters = $request->only('search', 'is_active', 'per_page');
        $sliders = $this->sliderService->list($filters);

        return Inertia::render('Admin/Sliders/Index', [
            'sliders' => $sliders,
            'filters' => $filters,
        ]);
    }

    /**
     * Store new slider.
     */
    public function store(SliderStoreRequest $request): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin() && ! $user->hasPermissionTo('sliders.create')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki hak akses (sliders.create) untuk menambah slider baru.');
        }

        $this->sliderService->store($request->validated());

        return redirect()->back()->with('success', 'Slider berhasil ditambahkan.');
    }

    /**
     * Update existing slider.
     */
    public function update(SliderUpdateRequest $request, Slider $slider): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin() && ! $user->hasPermissionTo('sliders.edit') && ! $user->hasPermissionTo('sliders.update')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki hak akses (sliders.edit) untuk mengubah slider.');
        }

        $this->sliderService->update($slider, $request->validated());

        return redirect()->back()->with('success', 'Slider berhasil diperbarui.');
    }

    /**
     * Delete slider.
     */
    public function destroy(Request $request, Slider $slider): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin() && ! $user->hasPermissionTo('sliders.delete')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki hak akses (sliders.delete) untuk menghapus slider.');
        }

        $this->sliderService->delete($slider);

        return redirect()->back()->with('success', 'Slider berhasil dihapus.');
    }
}

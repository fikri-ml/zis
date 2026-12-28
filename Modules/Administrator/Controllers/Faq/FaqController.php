<?php

namespace Modules\Administrator\Controllers\Faq;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Administrator\Requests\Faq\FaqStoreRequest;
use Modules\Administrator\Requests\Faq\FaqUpdateRequest;
use Modules\Administrator\Services\Faq\FaqService;

class FaqController extends Controller
{
    public function __construct(
        protected FaqService $faqService
    ) {}

    /**
     * Display a listing of FAQs.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin() && ! $user->hasPermissionTo('faqs.view') && ! $user->hasPermissionTo('faqs.read')) {
            abort(403, 'Anda tidak memiliki hak akses (faqs.view) untuk mengelola Tanya Jawab (FAQ).');
        }

        $filters = $request->only('search', 'category', 'status', 'per_page');
        $faqs = $this->faqService->list($filters);
        $categoryTags = $this->faqService->getCategoryTags();

        return Inertia::render('Admin/Faqs/Index', [
            'faqs' => $faqs,
            'categoryTags' => $categoryTags,
            'filters' => $filters,
        ]);
    }

    /**
     * Store a newly created FAQ.
     */
    public function store(FaqStoreRequest $request): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin() && ! $user->hasPermissionTo('faqs.create')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki hak akses (faqs.create) untuk menambah FAQ baru.');
        }

        $faq = $this->faqService->store($request->validated(), $user);

        return redirect()->back()->with('success', 'Pertanyaan FAQ berhasil ditambahkan.');
    }

    /**
     * Update an existing FAQ.
     */
    public function update(FaqUpdateRequest $request, Faq $faq): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin() && ! $user->hasPermissionTo('faqs.edit') && ! $user->hasPermissionTo('faqs.update')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki hak akses (faqs.edit) untuk mengubah FAQ.');
        }

        $this->faqService->update($faq, $request->validated());

        return redirect()->back()->with('success', 'Pertanyaan FAQ berhasil diperbarui.');
    }

    /**
     * Delete an FAQ.
     */
    public function destroy(Request $request, Faq $faq): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin() && ! $user->hasPermissionTo('faqs.delete')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki hak akses (faqs.delete) untuk menghapus FAQ.');
        }

        $this->faqService->delete($faq);

        return redirect()->back()->with('success', 'Pertanyaan FAQ berhasil dihapus.');
    }
}

<?php

namespace Modules\Administrator\Controllers\Article;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Administrator\Requests\Article\ArticleStoreRequest;
use Modules\Administrator\Requests\Article\ArticleUpdateRequest;
use Modules\Administrator\Services\Article\ArticleService;

class ArticleController extends Controller
{
    public function __construct(
        protected ArticleService $articleService
    ) {}

    /**
     * Display listing of articles.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin() && ! $user->hasPermissionTo('articles.view') && ! $user->hasPermissionTo('articles.read')) {
            abort(403, 'Anda tidak memiliki hak akses (articles.view) untuk mengelola Berita & Artikel.');
        }

        $filters = $request->only('search', 'category_id', 'status', 'per_page');
        $articles = $this->articleService->list($filters);
        $categories = $this->articleService->getArticleCategories();

        return Inertia::render('Admin/Articles/Index', [
            'articles' => $articles,
            'categories' => $categories,
            'filters' => $filters,
        ]);
    }

    /**
     * Store new article.
     */
    public function store(ArticleStoreRequest $request): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin() && ! $user->hasPermissionTo('articles.create')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki hak akses (articles.create) untuk membuat artikel baru.');
        }

        $this->articleService->store($request->validated(), $user);

        return redirect()->back()->with('success', 'Artikel berhasil diterbitkan.');
    }

    /**
     * Update existing article.
     */
    public function update(ArticleUpdateRequest $request, Article $article): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin() && ! $user->hasPermissionTo('articles.edit') && ! $user->hasPermissionTo('articles.update')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki hak akses (articles.edit) untuk memperbarui artikel.');
        }

        $this->articleService->update($article, $request->validated());

        return redirect()->back()->with('success', 'Artikel berhasil diperbarui.');
    }

    /**
     * Delete article.
     */
    public function destroy(Request $request, Article $article): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin() && ! $user->hasPermissionTo('articles.delete')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki hak akses (articles.delete) untuk menghapus artikel.');
        }

        $this->articleService->delete($article);

        return redirect()->back()->with('success', 'Artikel berhasil dihapus.');
    }

    /**
     * Upload embedded editor image.
     */
    public function uploadEditorImage(Request $request): JsonResponse
    {
        $request->validate([
            'image' => 'required|image|max:2048',
        ]);

        $result = $this->articleService->uploadEditorImage($request->file('image'));

        return response()->json($result);
    }
}

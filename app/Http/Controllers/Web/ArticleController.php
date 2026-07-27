<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ArticleService;
use App\Services\CategoryService;
use App\Services\TagService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function __construct(
        protected ArticleService $articleService,
        protected CategoryService $categoryService,
        protected TagService $tagService,
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'category_id', 'tag_id', 'sort']);
        $articles = $this->articleService->list($filters, 9);

        return view('articles.index', [
            'articles' => $articles,
            'categories' => $this->categoryService->all(),
            'tags' => $this->tagService->all(),
        ]);
    }

    public function show(string $slug): View
    {
        $article = $this->articleService->findBySlug($slug);

        abort_if(! $article, 404);

        $this->authorize('view', $article);

        $this->articleService->recordView($article);

        return view('articles.show', [
            'article' => $article,
            'related' => $this->articleService->related($article),
        ]);
    }
}
<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ArticleService;
use App\Services\CategoryService;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function __construct(
        protected CategoryService $categoryService,
        protected ArticleService $articleService,
    ) {}

    public function show(string $slug): View
    {
        $category = $this->categoryService->findBySlug($slug);

        abort_if(! $category, 404);

        $articles = $this->articleService->list(['category_id' => $category->id], 9);

        return view('categories.show', compact('category', 'articles'));
    }
}
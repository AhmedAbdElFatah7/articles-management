<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ArticleService;
use App\Services\CategoryService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        protected ArticleService $articleService,
        protected CategoryService $categoryService,
    ) {}

    public function __invoke(): View
    {
        return view('home', [
            'latestArticles' => $this->articleService->latest(6),
            'popularArticles' => $this->articleService->popular(5),
            'categories' => $this->categoryService->all(),
        ]);
    }
}
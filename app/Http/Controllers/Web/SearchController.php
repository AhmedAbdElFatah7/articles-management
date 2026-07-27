<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ArticleService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __construct(protected ArticleService $articleService) {}

    public function __invoke(Request $request): View
    {
        $term = $request->get('q');

        $articles = $this->articleService->list(['search' => $term], 9);

        return view('search.results', [
            'articles' => $articles,
            'term' => $term,
        ]);
    }
}
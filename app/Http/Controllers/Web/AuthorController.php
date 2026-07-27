<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class AuthorController extends Controller
{
    public function show(User $user): View
    {
        $articles = $user->publishedArticles()
            ->with(['category', 'tags'])
            ->latest('published_at')
            ->paginate(9);

        return view('authors.show', [
            'author' => $user,
            'articles' => $articles,
        ]);
    }
}
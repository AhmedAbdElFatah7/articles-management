<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Article\StoreArticleRequest;
use App\Http\Requests\Article\UpdateArticleRequest;
use App\Http\Resources\ArticleCollection;
use App\Http\Resources\ArticleResource;
use App\Models\Article;
use App\Services\ArticleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function __construct(protected ArticleService $articleService) {}

    public function index(Request $request): ArticleCollection
    {
        $filters = $request->only(['search', 'category_id', 'tag_id', 'sort']);
        $articles = $this->articleService->list($filters, (int) $request->get('per_page', 15));

        return new ArticleCollection($articles);
    }

    public function store(StoreArticleRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('articles', 'public');
        }

        $article = $this->articleService->create($data, $request->user()->id);

        return response()->json([
            'message' => 'Article created successfully.',
            'data' => new ArticleResource($article),
        ], 201);
    }

    public function show(string $slug): JsonResponse
    {
        $article = $this->articleService->findBySlug($slug);

        if (! $article) {
            return response()->json(['message' => 'Article not found.'], 404);
        }

        $this->authorize('view', $article);

        $this->articleService->recordView($article);

        return response()->json(['data' => new ArticleResource($article)]);
    }

    public function update(UpdateArticleRequest $request, Article $article): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            if ($article->cover_image) {
                Storage::disk('public')->delete($article->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('articles', 'public');
        }

        $article = $this->articleService->update($article, $data);

        return response()->json([
            'message' => 'Article updated successfully.',
            'data' => new ArticleResource($article),
        ]);
    }

    public function destroy(Article $article): JsonResponse
    {
        $this->authorize('delete', $article);

        $this->articleService->delete($article);

        return response()->json(['message' => 'Article deleted successfully.']);
    }

    public function restore(Request $request, int $id): JsonResponse
    {
        $this->articleService->restore($id);

        return response()->json(['message' => 'Article restored successfully.']);
    }

    public function forceDelete(int $id): JsonResponse
    {
        $this->articleService->forceDelete($id);

        return response()->json(['message' => 'Article permanently deleted.']);
    }

    public function trashed(Request $request): JsonResponse
    {
        $articles = $this->articleService->trashed((int) $request->get('per_page', 15));

        return response()->json(['data' => ArticleResource::collection($articles)]);
    }

    public function related(Article $article): JsonResponse
    {
        return response()->json([
            'data' => ArticleResource::collection($this->articleService->related($article)),
        ]);
    }

    public function popular(): JsonResponse
    {
        return response()->json([
            'data' => ArticleResource::collection($this->articleService->popular()),
        ]);
    }

    public function latest(): JsonResponse
    {
        return response()->json([
            'data' => ArticleResource::collection($this->articleService->latest()),
        ]);
    }
}
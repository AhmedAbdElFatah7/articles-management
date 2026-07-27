<?php

namespace App\Repositories;

use App\Models\Article;
use App\Repositories\Contracts\ArticleRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ArticleRepository implements ArticleRepositoryInterface
{
    public function __construct(protected Article $model) {}

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model::query()
            ->with(['user', 'category', 'tags'])
            ->published();

        if (! empty($filters['search'])) {
            $query->search($filters['search']);
        }

        if (! empty($filters['category_id'])) {
            $query->ofCategory((int) $filters['category_id']);
        }

        if (! empty($filters['tag_id'])) {
            $query->ofTag((int) $filters['tag_id']);
        }

        $sort = $filters['sort'] ?? 'latest';

        match ($sort) {
            'popular' => $query->popular(),
            default => $query->latest(),
        };

        return $query->paginate($perPage)->withQueryString();
    }

    public function findById(int $id): ?Article
    {
        return $this->model::with(['user', 'category', 'tags'])->find($id);
    }

    public function findBySlug(string $slug): ?Article
    {
        return $this->model::with(['user', 'category', 'tags'])
            ->where('slug', $slug)
            ->first();
    }

    public function create(array $data): Article
    {
        return $this->model::create($data);
    }

    public function update(Article $article, array $data): Article
    {
        $article->update($data);

        return $article->fresh(['user', 'category', 'tags']);
    }

    public function delete(Article $article): bool
    {
        return (bool) $article->delete();
    }

    public function restore(int $id): bool
    {
        $article = $this->model::onlyTrashed()->findOrFail($id);

        return (bool) $article->restore();
    }

    public function forceDelete(int $id): bool
    {
        $article = $this->model::onlyTrashed()->findOrFail($id);

        return (bool) $article->forceDelete();
    }

    public function related(Article $article, int $limit = 4): Collection
    {
        return $this->model::query()
            ->published()
            ->where('id', '!=', $article->id)
            ->where('category_id', $article->category_id)
            ->with(['user', 'category'])
            ->limit($limit)
            ->get();
    }

    public function popular(int $limit = 5): Collection
    {
        return $this->model::query()
            ->published()
            ->popular()
            ->with(['user', 'category'])
            ->limit($limit)
            ->get();
    }

    public function latest(int $limit = 5): Collection
    {
        return $this->model::query()
            ->published()
            ->latest()
            ->with(['user', 'category'])
            ->limit($limit)
            ->get();
    }

    public function withTrashedPaginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model::onlyTrashed()->paginate($perPage);
    }
}
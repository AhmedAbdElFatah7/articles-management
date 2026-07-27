<?php

namespace App\Repositories\Contracts;

use App\Models\Article;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ArticleRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function findById(int $id): ?Article;

    public function findBySlug(string $slug): ?Article;

    public function create(array $data): Article;

    public function update(Article $article, array $data): Article;

    public function delete(Article $article): bool;

    public function restore(int $id): bool;

    public function forceDelete(int $id): bool;

    public function related(Article $article, int $limit = 4): Collection;

    public function popular(int $limit = 5): Collection;

    public function latest(int $limit = 5): Collection;

    public function withTrashedPaginate(int $perPage = 15): LengthAwarePaginator;
}
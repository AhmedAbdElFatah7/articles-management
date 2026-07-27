<?php

namespace App\Repositories;

use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class CategoryRepository implements CategoryRepositoryInterface
{
    public function __construct(protected Category $model) {}

    public function all(): Collection
    {
        return $this->model::withCount('publishedArticles')->orderBy('name')->get();
    }

    public function findBySlug(string $slug): ?Category
    {
        return $this->model::where('slug', $slug)->first();
    }

    public function create(array $data): Category
    {
        return $this->model::create($data);
    }

    public function update(Category $category, array $data): Category
    {
        $category->update($data);

        return $category->fresh();
    }

    public function delete(Category $category): bool
    {
        return (bool) $category->delete();
    }
}
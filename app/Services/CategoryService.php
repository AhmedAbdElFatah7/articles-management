<?php

namespace App\Services;

use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class CategoryService
{
    public function __construct(protected CategoryRepositoryInterface $categories) {}

    public function all(): Collection
    {
        return Cache::remember('categories:all', 3600, fn () => $this->categories->all());
    }

    public function findBySlug(string $slug): ?Category
    {
        return $this->categories->findBySlug($slug);
    }

    public function create(array $data): Category
    {
        $category = $this->categories->create($data);
        Cache::forget('categories:all');

        return $category;
    }

    public function update(Category $category, array $data): Category
    {
        $updated = $this->categories->update($category, $data);
        Cache::forget('categories:all');

        return $updated;
    }

    public function delete(Category $category): bool
    {
        $result = $this->categories->delete($category);
        Cache::forget('categories:all');

        return $result;
    }
}
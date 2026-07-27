<?php

namespace App\Repositories;

use App\Models\Tag;
use App\Repositories\Contracts\TagRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class TagRepository implements TagRepositoryInterface
{
    public function __construct(protected Tag $model) {}

    public function all(): Collection
    {
        return $this->model::orderBy('name')->get();
    }

    public function findBySlug(string $slug): ?Tag
    {
        return $this->model::where('slug', $slug)->first();
    }

    public function create(array $data): Tag
    {
        return $this->model::create($data);
    }

    public function update(Tag $tag, array $data): Tag
    {
        $tag->update($data);

        return $tag->fresh();
    }

    public function delete(Tag $tag): bool
    {
        return (bool) $tag->delete();
    }
}

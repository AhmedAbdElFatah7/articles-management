<?php

namespace App\Services;

use App\Models\Tag;
use App\Repositories\Contracts\TagRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class TagService
{
    public function __construct(protected TagRepositoryInterface $tags) {}

    public function all(): Collection
    {
        return $this->tags->all();
    }

    public function findBySlug(string $slug): ?Tag
    {
        return $this->tags->findBySlug($slug);
    }

    public function create(array $data): Tag
    {
        return $this->tags->create($data);
    }

    public function update(Tag $tag, array $data): Tag
    {
        return $this->tags->update($tag, $data);
    }

    public function delete(Tag $tag): bool
    {
        return $this->tags->delete($tag);
    }
}

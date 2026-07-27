<?php

namespace App\Services;

use App\Enums\ArticleStatus;
use App\Events\ArticlePublished;
use App\Models\Article;
use App\Repositories\Contracts\ArticleRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ArticleService
{
    protected const CACHE_TTL = 3600; // 1 hour

    public function __construct(protected ArticleRepositoryInterface $articles) {}

    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->articles->paginate($filters, $perPage);
    }

    public function findBySlug(string $slug): ?Article
    {
        return $this->articles->findBySlug($slug);
    }

    public function create(array $data, int $userId): Article
    {
        $data['user_id'] = $userId;
        $data['reading_time'] = $this->calculateReadingTime($data['content']);

        if (($data['status'] ?? null) === ArticleStatus::Published->value) {
            $data['published_at'] = now();
        }

        $tagIds = $data['tags'] ?? [];
        unset($data['tags']);

        $article = $this->articles->create($data);

        if (! empty($tagIds)) {
            $article->tags()->sync($tagIds);
        }

        $this->flushHomepageCache();

        if ($article->isPublished()) {
            event(new ArticlePublished($article));
        }

        return $article->fresh(['user', 'category', 'tags']);
    }

    public function update(Article $article, array $data): Article
    {
        $wasPublished = $article->isPublished();

        if (isset($data['content'])) {
            $data['reading_time'] = $this->calculateReadingTime($data['content']);
        }

        if (($data['status'] ?? null) === ArticleStatus::Published->value && ! $wasPublished) {
            $data['published_at'] = now();
        }

        $tagIds = $data['tags'] ?? null;
        unset($data['tags']);

        $article = $this->articles->update($article, $data);

        if ($tagIds !== null) {
            $article->tags()->sync($tagIds);
        }

        $this->flushHomepageCache();
        $this->flushArticleCache($article->slug);

        if (! $wasPublished && $article->fresh()->isPublished()) {
            event(new ArticlePublished($article));
        }

        return $article->fresh(['user', 'category', 'tags']);
    }

    public function delete(Article $article): bool
    {
        $result = $this->articles->delete($article);

        $this->flushHomepageCache();
        $this->flushArticleCache($article->slug);

        return $result;
    }

    public function restore(int $id): bool
    {
        $result = $this->articles->restore($id);

        $this->flushHomepageCache();

        return $result;
    }

    public function forceDelete(int $id): bool
    {
        return $this->articles->forceDelete($id);
    }

    public function trashed(int $perPage = 15): LengthAwarePaginator
    {
        return $this->articles->withTrashedPaginate($perPage);
    }

    public function recordView(Article $article): void
    {
        $article->incrementViews();
    }

    public function related(Article $article, int $limit = 4): Collection
    {
        return Cache::remember(
            "article:{$article->id}:related",
            self::CACHE_TTL,
            fn () => $this->articles->related($article, $limit)
        );
    }

    public function popular(int $limit = 5): Collection
    {
        return Cache::remember(
            "articles:popular:{$limit}",
            self::CACHE_TTL,
            fn () => $this->articles->popular($limit)
        );
    }

    public function latest(int $limit = 5): Collection
    {
        return Cache::remember(
            "articles:latest:{$limit}",
            self::CACHE_TTL,
            fn () => $this->articles->latest($limit)
        );
    }

    protected function calculateReadingTime(string $content): int
    {
        $wordsPerMinute = 200;
        $wordCount = str_word_count(strip_tags($content));

        return (int) max(1, ceil($wordCount / $wordsPerMinute));
    }

    protected function flushHomepageCache(): void
    {
        Cache::forget('articles:popular:5');
        Cache::forget('articles:latest:5');
    }

    protected function flushArticleCache(string $slug): void
    {
        Cache::forget("article:{$slug}");
    }
}
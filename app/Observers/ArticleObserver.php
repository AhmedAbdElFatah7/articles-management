<?php

namespace App\Observers;

use App\Models\Article;
use Spatie\Activitylog\Facades\Activity;

class ArticleObserver
{
    public function created(Article $article): void
    {
        activity()
            ->performedOn($article)
            ->causedBy($article->user_id)
            ->log('Article created');
    }

    public function updated(Article $article): void
    {
        activity()
            ->performedOn($article)
            ->causedBy($article->user_id)
            ->withProperties(['changes' => $article->getChanges()])
            ->log('Article updated');
    }

    public function deleted(Article $article): void
    {
        activity()
            ->performedOn($article)
            ->log('Article soft deleted');
    }

    public function restored(Article $article): void
    {
        activity()
            ->performedOn($article)
            ->log('Article restored');
    }
}
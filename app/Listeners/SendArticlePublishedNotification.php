<?php

namespace App\Listeners;

use App\Events\ArticlePublished;
use App\Notifications\ArticlePublishedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendArticlePublishedNotification implements ShouldQueue
{
    public function handle(ArticlePublished $event): void
    {
        $event->article->user->notify(
            new ArticlePublishedNotification($event->article)
        );
    }
}
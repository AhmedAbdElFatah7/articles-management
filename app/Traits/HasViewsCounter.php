<?php

namespace App\Traits;

trait HasViewsCounter
{
    public function incrementViews(): void
    {
        $this->increment('views_count');
    }
}
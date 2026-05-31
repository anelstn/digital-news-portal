<?php

namespace App\Policies;

use App\Models\News;
use App\Models\User;

class NewsPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view_news_dashboard');
    }

    public function view(?User $user, News $news): bool
    {
        if ($news->status === 'published') {
            return true;
        }

        if (! $user) {
            return false;
        }

        return $user->can('manage_all_news') || (int) $news->user_id === (int) $user->id;
    }

    public function create(User $user): bool
    {
        return $user->can('create_news');
    }

    public function update(User $user, News $news): bool
    {
        return $user->can('manage_all_news') || ((int) $news->user_id === (int) $user->id && $user->hasRole('editor'));
    }

    public function delete(User $user, News $news): bool
    {
        return $this->update($user, $news);
    }
}

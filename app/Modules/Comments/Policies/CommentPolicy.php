<?php

namespace App\Modules\Comments\Policies;

use App\Modules\Blog\Models\Post;
use App\Modules\Comments\Models\Comment;
use App\Modules\User\Models\User;
use Illuminate\Support\Facades\Gate;

class CommentPolicy
{
    public function create(User $user, Post $post): bool
    {
        return (bool) $post->allow_comments && Gate::forUser($user)->allows('view', $post);
    }

    public function delete(User $user, Comment $comment): bool
    {
        if ((int) $user->getKey() === (int) $comment->user_id) {
            return true;
        }

        return (int) $user->getKey() === (int) ($comment->post?->user_id ?? 0);
    }
}

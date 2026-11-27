<?php

namespace App\Modules\Blog\Policies;

use App\Modules\Blog\Models\Post;
use App\Modules\Friends\Services\FriendServiceInterface;
use App\Modules\User\Models\User;

class PostPolicy
{
    public function view(?User $viewer, Post $post): bool
    {
        if ($viewer && (int) $viewer->getKey() === (int) $post->user_id) {
            return true;
        }

        if ($post->visibility === Post::VISIBILITY_PUBLIC) {
            return true;
        }

        if ($post->visibility === Post::VISIBILITY_FRIENDS && $viewer) {
            return app(FriendServiceInterface::class)->areFriends($viewer, (int) $post->user_id);
        }

        return false;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Post $post): bool
    {
        return (int) $user->getKey() === (int) $post->user_id;
    }

    public function delete(User $user, Post $post): bool
    {
        return (int) $user->getKey() === (int) $post->user_id;
    }
}

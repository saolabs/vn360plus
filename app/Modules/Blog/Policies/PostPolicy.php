<?php

namespace App\Modules\Blog\Policies;

use App\Modules\Blog\Models\Post;
use App\Modules\Friends\Services\BlockService;
use App\Modules\Friends\Services\FriendServiceInterface;
use App\Modules\User\Models\User;
use Illuminate\Support\Facades\Gate;

class PostPolicy
{
    public function view(?User $viewer, Post $post): bool
    {
        if ($viewer && (int) $viewer->getKey() === (int) $post->user_id) {
            return true;
        }

        if ($post->isScheduled()) {
            return false;
        }

        if ($post->visibility === Post::VISIBILITY_PUBLIC) {
            return true;
        }

        if ($post->visibility === Post::VISIBILITY_FRIENDS && $viewer) {
            return app(FriendServiceInterface::class)->areFriends($viewer, (int) $post->user_id);
        }

        if (in_array($post->visibility, Post::CIRCLE_VISIBILITIES, true) && $viewer) {
            return app(FriendServiceInterface::class)->areFriends($viewer, (int) $post->user_id)
                && app(BlockService::class)->circleOf((int) $post->user_id, (int) $viewer->getKey()) === $post->visibility;
        }

        return false;
    }

    public function update(User $user, Post $post): bool
    {
        return (int) $user->getKey() === (int) $post->user_id;
    }

    public function delete(User $user, Post $post): bool
    {
        return (int) $user->getKey() === (int) $post->user_id
            || ($post->visibility !== Post::VISIBILITY_PRIVATE && Gate::forUser($user)->allows('admin.posts.delete'));
    }

    // Khu quản trị (kiểm duyệt).
    public function viewAny(User $user): bool
    {
        return Gate::forUser($user)->allows('admin.posts.view');
    }

    public function viewTrash(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function restore(User $user, Post $post): bool
    {
        return $post->visibility !== Post::VISIBILITY_PRIVATE && Gate::forUser($user)->allows('admin.posts.restore');
    }
}

<?php

namespace App\Modules\Comments\Policies;

use App\Modules\Blog\Models\Post;
use App\Modules\Comments\Models\Comment;
use App\Modules\User\Models\User;
use Illuminate\Support\Facades\Gate;

class CommentPolicy
{
    public function create(User $user, ?Post $post = null): bool
    {
        return $post !== null && $post->allow_comments && Gate::forUser($user)->allows('view', $post);
    }

    public function delete(User $user, Comment $comment): bool
    {
        if ((int) $user->getKey() === (int) $comment->user_id) {
            return true;
        }

        return (int) $user->getKey() === (int) ($comment->post?->user_id ?? 0)
            || ($this->moderatable($comment) && Gate::forUser($user)->allows('admin.comments.delete'));
    }

    // Khu quản trị (kiểm duyệt).
    public function viewAny(User $user): bool
    {
        return Gate::forUser($user)->allows('admin.comments.view');
    }

    public function viewTrash(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function restore(User $user, Comment $comment): bool
    {
        return $this->moderatable($comment) && Gate::forUser($user)->allows('admin.comments.restore');
    }

    private function moderatable(Comment $comment): bool
    {
        return $comment->post?->visibility !== Post::VISIBILITY_PRIVATE;
    }
}

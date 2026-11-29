<?php

namespace App\Modules\Comments\Services;

use App\Modules\Blog\Models\Post;
use App\Modules\Comments\Models\Comment;
use App\Modules\User\Models\User;

interface CommentServiceInterface
{
    public function addComment(Post $post, User $author, string $content, ?int $parentId = null): Comment;

    public function findComment(int $id): ?Comment;

    public function deleteComment(Comment $comment): void;
}

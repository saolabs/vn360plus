<?php

namespace App\Modules\Comments\Services;

use App\Modules\Blog\Models\Post;
use App\Modules\Comments\Models\Comment;
use App\Modules\Comments\Repositories\CommentRepositoryInterface;
use App\Modules\User\Models\User;
use Saola\Core\Services\ModuleService;

class CommentService extends ModuleService implements CommentServiceInterface
{
    public function __construct(private CommentRepositoryInterface $repo)
    {
        $this->repository = $repo;
        parent::__construct();
    }

    public function addComment(Post $post, User $author, string $content): Comment
    {
        /** @var Comment */
        return $this->repo->create([
            'post_id' => $post->getKey(),
            'user_id' => $author->getKey(),
            'content' => trim($content),
        ]);
    }

    public function findComment(int $id): ?Comment
    {
        return $this->repo->findById($id);
    }

    public function deleteComment(Comment $comment): void
    {
        $comment->delete();
    }
}

<?php

namespace App\Modules\Comments\Services;

use App\Modules\Blog\Models\Post;
use App\Modules\Comments\Models\Comment;
use App\Modules\Comments\Repositories\CommentRepositoryInterface;
use App\Modules\User\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Saola\Core\Services\ModuleService;

class CommentService extends ModuleService implements CommentServiceInterface
{
    public function __construct(private CommentRepositoryInterface $repo)
    {
        $this->repository = $repo;
        parent::__construct();
    }

    public function addComment(Post $post, User $author, string $content, ?int $parentId = null): Comment
    {
        // Chỉ một cấp: trả lời một câu trả lời thì gắn vào bình luận gốc; id của bài khác bị bỏ qua.
        $parent = $parentId ? $post->comments()->find($parentId) : null;

        /** @var Comment */
        return $this->repo->create([
            'parent_id' => $parent ? ($parent->parent_id ?? $parent->getKey()) : null,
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

    // ── Khu quản trị ────────────────────────────────────────────────────────

    public function adminQuery(Request $request): Builder
    {
        return Comment::query()->whereIn('post_id', Post::query()->where('visibility', '!=', Post::VISIBILITY_PRIVATE)->select('id'));
    }

    public function adminAuthor(Comment $comment, Request $request): string
    {
        return (string) ($comment->user?->username ?? '');
    }

    public function adminPost(Comment $comment, Request $request): string
    {
        return (string) ($comment->post?->title ?? '');
    }
}

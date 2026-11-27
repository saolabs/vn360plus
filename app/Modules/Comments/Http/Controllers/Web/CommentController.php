<?php

namespace App\Modules\Comments\Http\Controllers\Web;

use App\Http\Controllers\WebController;
use App\Modules\Blog\Services\PostServiceInterface;
use App\Modules\Comments\Http\Requests\StoreCommentRequest;
use App\Modules\Comments\Services\CommentServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CommentController extends WebController
{
    protected $module = 'comments';

    public function __construct(
        private CommentServiceInterface $commentService,
        private PostServiceInterface $postService,
    ) {
        parent::__construct();
    }

    public function store(StoreCommentRequest $request, int $id)
    {
        $post = $this->postService->findPost($id);
        $actor = $request->user();

        if (! $post || ! Gate::forUser($actor)->allows('view', $post)) {
            abort(404);
        }

        if (! $post->allow_comments) {
            abort(403, trans('y360.blog.comment_disabled'));
        }

        $this->commentService->addComment($post, $actor, $request->validated('content'));

        return redirect($post->url().'#comments')->with('status', 'Đã đăng bình luận!');
    }

    public function destroy(Request $request, int $id)
    {
        $comment = $this->commentService->findComment($id);
        if (! $comment) {
            abort(404);
        }

        abort_unless(Gate::forUser($request->user())->allows('delete', $comment), 403);

        $postUrl = $comment->post?->url() ?? '/';
        $this->commentService->deleteComment($comment);

        return redirect($postUrl.'#comments')->with('status', 'Đã xóa bình luận.');
    }
}

<?php

namespace App\Modules\Comments\Repositories;

use App\Modules\Comments\Models\Comment;
use Saola\Core\Database\Repositories\BaseRepository;

class CommentRepository extends BaseRepository implements CommentRepositoryInterface
{
    protected $model = Comment::class;

    public function findById(int $id): ?Comment
    {
        /** @var Comment|null */
        return $this->query()->with('post')->find($id);
    }
}

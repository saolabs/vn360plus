<?php

namespace App\Modules\Comments\Repositories;

use App\Modules\Comments\Models\Comment;

interface CommentRepositoryInterface
{
    public function findById(int $id): ?Comment;
}

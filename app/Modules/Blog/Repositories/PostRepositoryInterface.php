<?php

namespace App\Modules\Blog\Repositories;

use App\Modules\Blog\Models\Post;
use App\Modules\User\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface PostRepositoryInterface
{
    public function findById(int $id): ?Post;

    public function latestPublic(int $limit = 10): Collection;

    public function recentVisibleForUser(User $author, ?User $viewer, int $limit = 5): Collection;

    public function paginateForAuthor(User $author, ?User $viewer, ?string $tagSlug = null, int $perPage = 10, array $filters = []): LengthAwarePaginator;

    public function publicForRss(User $author, int $limit = 20): Collection;

    public function recentVisibleForUsers(array $authorIds, ?User $viewer, int $limit = 30): Collection;

    public function visibleTagsForAuthor(User $author, ?User $viewer): array;
}

<?php

namespace App\Modules\Blog\Services;

use App\Modules\Blog\Models\Post;
use App\Modules\User\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface PostServiceInterface
{
    public function createPost(User $author, array $data): Post;

    public function updatePost(Post $post, array $data): Post;

    public function deletePost(Post $post): void;

    public function findPost(int $id): ?Post;

    public function latestPublicPosts(int $limit = 10): array;

    public function recentVisibleForProfile(User $author, ?User $viewer, int $limit = 5): array;

    public function paginateForAuthor(User $author, ?User $viewer, ?string $tagSlug = null, int $perPage = 10, array $filters = []): LengthAwarePaginator;

    public function publicForRss(User $author, int $limit = 20): Collection;

    public function recentVisibleForFeed(array $authorIds, User $viewer, int $limit = 30): Collection;

    public function visibleTagsForAuthor(User $author, ?User $viewer): array;

    public function moodOptions(): array;
}

<?php

namespace App\Modules\Friends\Repositories;

use App\Modules\Friends\Models\Friendship;
use Illuminate\Database\Eloquent\Collection;

interface FriendshipRepositoryInterface
{
    public function findById(int $id): ?Friendship;

    public function findBetween(int $userA, int $userB): ?Friendship;

    public function acceptedFriendIds(int $userId): array;

    public function acceptedFriends(int $userId, ?int $limit = null): Collection;

    public function pendingIncoming(int $userId): Collection;

    public function pendingOutgoing(int $userId): Collection;
}

<?php

namespace App\Modules\Friends\Services;

use App\Modules\Friends\Models\Friendship;
use App\Modules\User\Models\User;
use Illuminate\Database\Eloquent\Collection;

interface FriendServiceInterface
{
    public function areFriends(User|int $a, User|int $b): bool;

    public function relationshipStatus(?User $viewer, User $target): array;

    public function friendIds(User|int $user): array;

    public function acceptedFriendsWithFriendship(User $user): array;

    public function friendGrid(User $user, int $limit = 12): array;

    public function pendingIncoming(User $user): array;

    public function pendingOutgoing(User $user): array;

    public function sendRequest(User $requester, User $addressee): Friendship;

    public function acceptRequest(User $actor, Friendship $friendship): Friendship;

    public function removeFriendship(User $actor, Friendship $friendship): void;

    public function findFriendship(int $id): ?Friendship;

    public function listAllFriendships(User $user): Collection;
}

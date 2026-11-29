<?php

namespace App\Modules\Friends\Services;

use App\Modules\Friends\Models\Friendship;
use App\Modules\Friends\Repositories\FriendshipRepositoryInterface;
use App\Modules\User\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Saola\Core\Services\ModuleService;

class FriendService extends ModuleService implements FriendServiceInterface
{
    public function __construct(private FriendshipRepositoryInterface $repo)
    {
        $this->repository = $repo;
        parent::__construct();
    }

    public function areFriends(User|int $a, User|int $b): bool
    {
        $idA = $a instanceof User ? (int) $a->getKey() : (int) $a;
        $idB = $b instanceof User ? (int) $b->getKey() : (int) $b;

        if ($idA === $idB) {
            return false;
        }

        $friendship = $this->repo->findBetween($idA, $idB);

        return $friendship !== null && $friendship->status === Friendship::STATUS_ACCEPTED;
    }

    public function relationshipStatus(?User $viewer, User $target): array
    {
        if (! $viewer) {
            return ['status' => 'guest', 'friendship_id' => 0];
        }
        if ($viewer->is($target)) {
            return ['status' => 'self', 'friendship_id' => 0];
        }

        $blocks = app(BlockService::class);
        if ($blocks->hasBlocked((int) $viewer->getKey(), (int) $target->getKey())) {
            return ['status' => 'blocked', 'friendship_id' => 0];
        }
        if ($blocks->hasBlocked((int) $target->getKey(), (int) $viewer->getKey())) {
            return ['status' => 'blocked_by', 'friendship_id' => 0];
        }

        $friendship = $this->repo->findBetween((int) $viewer->getKey(), (int) $target->getKey());
        if (! $friendship) {
            return ['status' => 'none', 'friendship_id' => 0];
        }
        if ($friendship->status === Friendship::STATUS_ACCEPTED) {
            return ['status' => 'accepted', 'friendship_id' => (int) $friendship->getKey()];
        }

        return [
            'status' => (int) $friendship->requester_id === (int) $viewer->getKey() ? 'pending_sent' : 'pending_received',
            'friendship_id' => (int) $friendship->getKey(),
        ];
    }

    public function friendIds(User|int $user): array
    {
        $userId = $user instanceof User ? (int) $user->getKey() : (int) $user;

        return $this->repo->acceptedFriendIds($userId);
    }

    public function acceptedFriendsWithFriendship(User $user): array
    {
        $userId = (int) $user->getKey();
        $rows = Friendship::query()
            ->with(['requester', 'addressee'])
            ->where('status', Friendship::STATUS_ACCEPTED)
            ->where(function ($query) use ($userId) {
                $query->where('requester_id', $userId)->orWhere('addressee_id', $userId);
            })
            ->latest('updated_at')
            ->get();

        $items = [];
        foreach ($rows as $row) {
            $friend = (int) $row->requester_id === $userId ? $row->addressee : $row->requester;
            if ($friend) {
                $items[] = [
                    'friendship_id' => (int) $row->getKey(),
                    'online' => $friend->isOnline(),
                    ...$friend->toSummaryArray(),
                ];
            }
        }

        return $items;
    }

    public function friendGrid(User $user, int $limit = 12): array
    {
        return $this->repo->acceptedFriends((int) $user->getKey(), $limit)
            ->map(fn (User $friend) => $friend->toSummaryArray())
            ->values()
            ->all();
    }

    public function pendingIncoming(User $user): array
    {
        return $this->repo->pendingIncoming((int) $user->getKey())
            ->map(fn (Friendship $friendship) => [
                'id' => (int) $friendship->getKey(),
                'username' => (string) $friendship->requester->username,
                'display_name' => $friendship->requester->effectiveDisplayName(),
                'avatar_url' => $friendship->requester->avatarUrl(),
                'profile_url' => '/'.$friendship->requester->username,
            ])
            ->values()
            ->all();
    }

    public function pendingOutgoing(User $user): array
    {
        return $this->repo->pendingOutgoing((int) $user->getKey())
            ->map(fn (Friendship $friendship) => [
                'id' => (int) $friendship->getKey(),
                'username' => (string) $friendship->addressee->username,
                'display_name' => $friendship->addressee->effectiveDisplayName(),
                'avatar_url' => $friendship->addressee->avatarUrl(),
                'profile_url' => '/'.$friendship->addressee->username,
            ])
            ->values()
            ->all();
    }

    public function sendRequest(User $requester, User $addressee): Friendship
    {
        if ($requester->is($addressee)) {
            abort(422, 'Không thể tự kết bạn với chính mình.');
        }
        app(BlockService::class)->refuseIfBlocked($requester, $addressee);

        $existing = $this->repo->findBetween((int) $requester->getKey(), (int) $addressee->getKey());
        if ($existing) {
            if ($existing->status === Friendship::STATUS_PENDING && (int) $existing->addressee_id === (int) $requester->getKey()) {
                $existing->update(['status' => Friendship::STATUS_ACCEPTED]);
            }

            return $existing;
        }

        /** @var Friendship */
        return $this->repo->create([
            'requester_id' => $requester->getKey(),
            'addressee_id' => $addressee->getKey(),
            'status' => Friendship::STATUS_PENDING,
        ]);
    }

    public function acceptRequest(User $actor, Friendship $friendship): Friendship
    {
        abort_unless((int) $friendship->addressee_id === (int) $actor->getKey(), 403);
        if ($friendship->status !== Friendship::STATUS_ACCEPTED) {
            $friendship->update(['status' => Friendship::STATUS_ACCEPTED]);
        }

        return $friendship->fresh();
    }

    public function removeFriendship(User $actor, Friendship $friendship): void
    {
        $actorId = (int) $actor->getKey();
        abort_unless((int) $friendship->requester_id === $actorId || (int) $friendship->addressee_id === $actorId, 403);
        [$a, $b] = [(int) $friendship->requester_id, (int) $friendship->addressee_id];
        $friendship->delete();
        DB::table('friend_circles')->where(fn ($q) => $q->where('user_id', $a)->where('friend_id', $b))
            ->orWhere(fn ($q) => $q->where('user_id', $b)->where('friend_id', $a))->delete();
    }

    public function findFriendship(int $id): ?Friendship
    {
        return $this->repo->findById($id);
    }

    public function listAllFriendships(User $user): Collection
    {
        $userId = (int) $user->getKey();

        return Friendship::query()
            ->where('requester_id', $userId)
            ->orWhere('addressee_id', $userId)
            ->get();
    }
}

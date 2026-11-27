<?php

namespace App\Modules\Friends\Repositories;

use App\Modules\Friends\Models\Friendship;
use App\Modules\User\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Saola\Core\Database\Repositories\BaseRepository;

class FriendshipRepository extends BaseRepository implements FriendshipRepositoryInterface
{
    protected $model = Friendship::class;

    public function findById(int $id): ?Friendship
    {
        /** @var Friendship|null */
        return $this->query()->find($id);
    }

    public function findBetween(int $userA, int $userB): ?Friendship
    {
        /** @var Friendship|null */
        return $this->query()
            ->where(function ($query) use ($userA, $userB) {
                $query->where('requester_id', $userA)->where('addressee_id', $userB);
            })
            ->orWhere(function ($query) use ($userA, $userB) {
                $query->where('requester_id', $userB)->where('addressee_id', $userA);
            })
            ->first();
    }

    public function acceptedFriendIds(int $userId): array
    {
        $rows = $this->query()
            ->where('status', Friendship::STATUS_ACCEPTED)
            ->where(function ($query) use ($userId) {
                $query->where('requester_id', $userId)->orWhere('addressee_id', $userId);
            })
            ->get(['requester_id', 'addressee_id']);

        $ids = [];
        foreach ($rows as $row) {
            $ids[] = (int) ((int) $row->requester_id === $userId ? $row->addressee_id : $row->requester_id);
        }

        return array_values(array_unique($ids));
    }

    public function acceptedFriends(int $userId, ?int $limit = null): Collection
    {
        $friendIds = $this->acceptedFriendIds($userId);
        if ($friendIds === []) {
            return new Collection;
        }

        $query = User::query()->whereIn('id', $friendIds)->orderBy('name');
        if ($limit !== null) {
            $query->limit($limit);
        }

        return $query->get();
    }

    public function pendingIncoming(int $userId): Collection
    {
        return $this->query()
            ->with('requester')
            ->where('addressee_id', $userId)
            ->where('status', Friendship::STATUS_PENDING)
            ->latest('id')
            ->get();
    }

    public function pendingOutgoing(int $userId): Collection
    {
        return $this->query()
            ->with('addressee')
            ->where('requester_id', $userId)
            ->where('status', Friendship::STATUS_PENDING)
            ->latest('id')
            ->get();
    }
}

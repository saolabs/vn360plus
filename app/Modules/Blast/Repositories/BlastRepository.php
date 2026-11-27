<?php

namespace App\Modules\Blast\Repositories;

use App\Modules\Blast\Models\Blast;
use Illuminate\Database\Eloquent\Collection;
use Saola\Core\Database\Repositories\BaseRepository;

class BlastRepository extends BaseRepository implements BlastRepositoryInterface
{
    protected $model = Blast::class;

    public function latestForUser(int $userId): ?Blast
    {
        return $this->query()
            ->where('user_id', $userId)
            ->latest('id')
            ->first();
    }

    public function recentForUsers(array $userIds, int $limit = 30): Collection
    {
        if ($userIds === []) {
            return new Collection;
        }

        return $this->query()
            ->with('user')
            ->whereIn('user_id', $userIds)
            ->latest('id')
            ->limit($limit)
            ->get();
    }
}

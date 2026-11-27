<?php

namespace App\Modules\Visitors\Repositories;

use App\Modules\Visitors\Models\ProfileVisit;
use Illuminate\Database\Eloquent\Collection;
use Saola\Core\Database\Repositories\BaseRepository;

class VisitorRepository extends BaseRepository implements VisitorRepositoryInterface
{
    protected $model = ProfileVisit::class;

    public function recordVisit(int $profileUserId, int $visitorId): void
    {
        $this->query()->updateOrCreate(
            [
                'profile_user_id' => $profileUserId,
                'visitor_id' => $visitorId,
            ],
            [
                'visited_at' => now(),
            ]
        );
    }

    public function recentVisitors(int $profileUserId, int $limit = 10): Collection
    {
        return $this->query()
            ->with('visitor')
            ->where('profile_user_id', $profileUserId)
            ->orderByDesc('visited_at')
            ->limit($limit)
            ->get();
    }
}

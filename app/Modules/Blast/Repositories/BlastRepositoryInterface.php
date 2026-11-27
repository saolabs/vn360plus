<?php

namespace App\Modules\Blast\Repositories;

use App\Modules\Blast\Models\Blast;
use Illuminate\Database\Eloquent\Collection;

interface BlastRepositoryInterface
{
    public function latestForUser(int $userId): ?Blast;

    public function recentForUsers(array $userIds, int $limit = 30): Collection;
}

<?php

namespace App\Modules\Visitors\Repositories;

use Illuminate\Database\Eloquent\Collection;

interface VisitorRepositoryInterface
{
    public function recordVisit(int $profileUserId, int $visitorId): void;

    public function recentVisitors(int $profileUserId, int $limit = 10): Collection;
}

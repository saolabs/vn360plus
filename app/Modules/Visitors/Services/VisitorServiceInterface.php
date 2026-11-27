<?php

namespace App\Modules\Visitors\Services;

use App\Modules\User\Models\User;

interface VisitorServiceInterface
{
    public function record(?User $viewer, User $profileOwner): void;

    public function recentFor(User $profileOwner, int $limit = 10): array;
}

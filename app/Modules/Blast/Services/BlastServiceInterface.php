<?php

namespace App\Modules\Blast\Services;

use App\Modules\Blast\Models\Blast;
use App\Modules\User\Models\User;
use Illuminate\Database\Eloquent\Collection;

interface BlastServiceInterface
{
    public function postBlast(User $user, array $data): Blast;

    public function latestForUser(User $user): ?array;

    public function recentForUsers(array $userIds, int $limit = 30): Collection;

    public function emoticonOptions(): array;
}

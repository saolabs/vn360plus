<?php

namespace App\Modules\Lists\Repositories;

use App\Modules\Lists\Models\UserList;
use Illuminate\Database\Eloquent\Collection;

interface UserListRepositoryInterface
{
    public function forUser(int $userId): Collection;

    public function upsertForUser(int $userId, string $type, string $title, array $items): UserList;

    public function deleteForUserType(int $userId, string $type): void;
}

<?php

namespace App\Modules\Lists\Repositories;

use App\Modules\Lists\Models\UserList;
use Illuminate\Database\Eloquent\Collection;
use Saola\Core\Database\Repositories\BaseRepository;

class UserListRepository extends BaseRepository implements UserListRepositoryInterface
{
    protected $model = UserList::class;

    public function forUser(int $userId): Collection
    {
        return $this->query()->where('user_id', $userId)->orderBy('id')->get();
    }

    public function upsertForUser(int $userId, string $type, string $title, array $items): UserList
    {
        /** @var UserList */
        return $this->query()->updateOrCreate(
            ['user_id' => $userId, 'type' => $type],
            ['title' => $title, 'items' => array_values($items)]
        );
    }

    public function deleteForUserType(int $userId, string $type): void
    {
        $this->query()->where('user_id', $userId)->where('type', $type)->delete();
    }
}

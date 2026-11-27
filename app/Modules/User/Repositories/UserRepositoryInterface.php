<?php

namespace App\Modules\User\Repositories;

use App\Modules\User\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

interface UserRepositoryInterface
{
    public function all(array $filters = [], array $relations = []): Collection;

    public function paginateUsers(array $filters = []): LengthAwarePaginator;

    public function directoryQuery(): Builder;

    public function updateAccount(User $user, array $data, bool $resetVerification = false): User;

    /** @return User|null */
    public function find($id);

    public function findByEmail(string $email, array $relations = []): ?User;

    /** @return User|false */
    public function create(array $data);

    /** @return User|false */
    public function update($id, array $data);

    /** @return bool|null */
    public function delete($id);
}

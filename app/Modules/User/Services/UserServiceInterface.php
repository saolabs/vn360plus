<?php

namespace App\Modules\User\Services;

use App\Modules\User\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface UserServiceInterface
{
    public function getAll(): Collection;

    public function paginateUsers(array $filters = []): LengthAwarePaginator;

    public function find($id): ?User;

    public function create(array $data): User;

    public function update($id, array $data): ?User;

    public function updateProfile(User $user, array $data): User;

    public function delete($id): bool;
}

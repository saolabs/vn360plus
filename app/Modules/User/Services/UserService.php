<?php

namespace App\Modules\User\Services;

use App\Modules\User\Models\User;
use App\Modules\User\Repositories\UserRepositoryInterface;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Saola\Core\Services\ModuleService;

class UserService extends ModuleService implements UserServiceInterface
{
    public function __construct(private UserRepositoryInterface $repo)
    {
        $this->repository = $repo;
        parent::__construct();
    }

    public function getAll(): Collection
    {
        return $this->repo->all();
    }

    public function paginateUsers(array $filters = []): LengthAwarePaginator
    {
        return $this->repo->paginateUsers($filters);
    }

    public function find($id): ?User
    {
        return $this->repo->find($id);
    }

    public function create(array $data = []): User
    {
        return $this->repo->create($data);
    }

    public function update($id, array $data = []): ?User
    {
        return $this->repo->update($id, $data) ?: null;
    }

    public function delete($id = null): bool
    {
        return (bool) $this->repo->delete($id);
    }

    public function updateProfile(User $user, array $data): User
    {
        $data = array_intersect_key($data, array_flip(['name', 'email']));
        $changedEmail = isset($data['email']) && $data['email'] !== $user->email;
        $mustVerify = $user instanceof MustVerifyEmail;
        $user = $this->repo->updateAccount($user, $data, $changedEmail && $mustVerify);
        if ($changedEmail && $mustVerify) {
            $user->sendEmailVerificationNotification();
        }

        return $user;
    }

    public function adminQuery(Request $request): Builder
    {
        return $this->repo->directoryQuery();
    }

    public function saveFromAdmin(?User $user, array $values, Request $request): User
    {
        $values = array_intersect_key($values, array_flip(['name', 'email', 'password']));
        if (empty($values['password'])) {
            unset($values['password']);
        }
        if (! $user) {
            return $this->create($values);
        }
        $reset = isset($values['email']) && $values['email'] !== $user->email && $user instanceof MustVerifyEmail;

        return $this->repo->updateAccount($user, $values, $reset);
    }
}

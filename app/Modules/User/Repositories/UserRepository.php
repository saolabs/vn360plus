<?php

namespace App\Modules\User\Repositories;

use App\Modules\User\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Saola\Core\Database\Repositories\BaseRepository;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    protected $model = User::class;

    public function directoryQuery(): Builder
    {
        return $this->query();
    }

    /** Internal verification metadata is never accepted as a mass-assigned request field. */
    public function updateAccount(User $user, array $data, bool $resetVerification = false): User
    {
        return $user->getConnection()->transaction(function () use ($user, $data, $resetVerification) {
            if ($resetVerification) {
                $user->forceFill(['email_verified_at' => null]);
            }
            $updated = $this->update($user, $data);
            if (! $updated instanceof User) {
                throw new \RuntimeException('Unable to update user account.');
            }

            return $updated;
        });
    }

    public function paginateUsers(array $filters = []): LengthAwarePaginator
    {
        $query = $this->query();
        $search = trim($filters['search'] ?? '');
        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%');
            });
        }

        $sort = in_array($filters['sort'] ?? '', ['id', 'name', 'email'], true) ? $filters['sort'] : 'id';
        $direction = ($filters['direction'] ?? 'asc') === 'desc' ? 'desc' : 'asc';
        $query->orderBy($sort, $direction);
        if ($sort !== 'id') {
            $query->orderBy('id');
        }

        return $query->paginate(min(100, max(1, (int) ($filters['per_page'] ?? 20))), ['id', 'name', 'email'], 'page', max(1, (int) ($filters['page'] ?? 1)));
    }

    public function all(array $filters = [], array $relations = []): Collection
    {
        if ($relations) {
            $this->with($relations);
        }

        return $this->get($filters);
    }

    public function findByEmail(string $email, array $relations = []): ?User
    {
        if ($relations) {
            $this->with($relations);
        }

        return $this->first(['email' => $email]);
    }
}

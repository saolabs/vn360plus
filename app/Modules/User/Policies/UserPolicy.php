<?php

namespace App\Modules\User\Policies;

use App\Modules\User\Models\User;
use Illuminate\Support\Facades\Gate;

/** Host-defined abilities are deliberately distinct from the policy methods. */
class UserPolicy
{
    public function viewAny(User $actor): bool
    {
        return Gate::forUser($actor)->allows('users.viewAny');
    }

    public function view(User $actor, User $user): bool
    {
        return Gate::forUser($actor)->allows('users.view', $user);
    }

    public function create(User $actor): bool
    {
        return Gate::forUser($actor)->allows('users.create');
    }

    public function update(User $actor, User $user): bool
    {
        return Gate::forUser($actor)->allows('users.update', $user);
    }

    public function delete(User $actor, User $user): bool
    {
        return Gate::forUser($actor)->allows('users.delete', $user);
    }
}

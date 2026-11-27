<?php

namespace App\Modules\Lists\Services;

use App\Modules\User\Models\User;

interface UserListServiceInterface
{
    public function listsForUser(User $user): array;

    public function editableListsForUser(User $user): array;

    public function saveUserLists(User $user, array $listsInput): void;
}

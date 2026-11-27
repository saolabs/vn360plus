<?php

namespace App\Modules\Auth\Services;

use App\Modules\User\Models\User;

interface AuthServiceInterface
{
    public function register(array $data): User;

    public function attemptLogin(string $login, string $password, bool $remember, string $throttleKey): bool;
}

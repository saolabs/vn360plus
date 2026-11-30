<?php

namespace App\Modules\Auth\Services;

use App\Modules\User\Models\User;

interface AuthServiceInterface
{
    public function register(array $data): User;

    public function registerFromGoogle(array $profile, array $data): User;

    public function suggestUsername(string $email): string;

    public function attemptLogin(string $login, string $password, bool $remember, string $throttleKey): bool;

    public function setPassword(\App\Modules\User\Models\User $user, string $password, ?string $keepSessionId = null): void;
}

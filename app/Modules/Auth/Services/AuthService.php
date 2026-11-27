<?php

namespace App\Modules\Auth\Services;

use App\Modules\User\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Saola\Core\Services\ModuleService;

class AuthService extends ModuleService implements AuthServiceInterface
{
    public function register(array $data): User
    {
        $user = User::create([
            'name' => trim((string) $data['name']),
            'display_name' => trim((string) $data['name']),
            'username' => strtolower(trim((string) $data['username'])),
            'email' => strtolower(trim((string) $data['email'])),
            'password' => (string) $data['password'],
            'theme' => 'classic',
        ]);

        Auth::guard('web')->login($user);

        return $user;
    }

    public function attemptLogin(string $login, string $password, bool $remember, string $throttleKey): bool
    {
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            throw ValidationException::withMessages([
                'login' => [trans('y360.auth.throttled')],
            ]);
        }

        $login = trim($login);
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $credentials = [
            $field => strtolower($login),
            'password' => $password,
        ];

        if (! Auth::guard('web')->attempt($credentials, $remember)) {
            RateLimiter::hit($throttleKey, 60);

            return false;
        }

        RateLimiter::clear($throttleKey);

        return true;
    }
}

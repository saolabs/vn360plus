<?php

namespace App\Modules\Auth\Services;

use App\Modules\BlogPortal\Models\Blog;
use App\Modules\User\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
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

    /** Tài khoản mới từ hồ sơ Google đã xác minh email; mật khẩu ngẫu nhiên, muốn dùng thì đặt lại qua email. */
    public function registerFromGoogle(array $profile): User
    {
        $email = strtolower((string) $profile['email']);
        $name = trim((string) ($profile['name'] ?? '')) ?: Str::before($email, '@');
        $user = User::create([
            'name' => mb_substr($name, 0, 255),
            'display_name' => mb_substr($name, 0, 255),
            'username' => $this->freeUsername(Str::before($email, '@')),
            'email' => $email,
            'password' => Str::random(40),
            'theme' => 'classic',
        ]);
        $user->forceFill(['google_id' => (string) $profile['sub'], 'email_verified_at' => now()])->save();

        return $user;
    }

    /** Tên blog hợp lệ và chưa ai dùng, lấy gốc từ phần trước @ của email. */
    private function freeUsername(string $seed): string
    {
        $base = trim(substr((string) preg_replace('/[^a-z0-9_.]/', '', strtolower(Str::ascii($seed))), 0, 24), '.');
        $base = strlen($base) >= 3 ? $base : 'blogger';
        $reserved = config('yahoo360.reserved_usernames', []);
        $name = $base;
        for ($i = 2; in_array($name, $reserved, true) || User::query()->where('username', $name)->exists() || Blog::query()->where('slug', $name)->exists(); $i++) {
            $name = $base.$i;
        }

        return $name;
    }

    /** Đặt mật khẩu mới và thu hồi mọi phiên, mã "ghi nhớ" và mã chat khác. */
    public function setPassword(User $user, string $password, ?string $keepSessionId = null): void
    {
        $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
        $user->tokens()->delete();
        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))->where('user_id', $user->getKey())
                ->when($keepSessionId, fn ($q) => $q->where('id', '!=', $keepSessionId))->delete();
        }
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

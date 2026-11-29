<?php

namespace App\Modules\Auth\Services;

use Illuminate\Support\Facades\Http;

/** Đăng nhập Google theo luồng OAuth 2 "authorization code". Bật khi .env có đủ client id và secret. */
class GoogleAuth
{
    public static function enabled(): bool
    {
        return config('services.google.client_id') && config('services.google.client_secret');
    }

    public function redirectUri(): string
    {
        return rtrim(config('app.url'), '/').'/auth/google/callback';
    }

    public function authorizeUrl(string $state): string
    {
        return 'https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query([
            'client_id' => config('services.google.client_id'),
            'redirect_uri' => $this->redirectUri(),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ]);
    }

    /** Hồ sơ của người vừa đồng ý, hoặc null nếu mã sai hay Google chưa xác minh email. */
    public function profile(string $code): ?array
    {
        try {
            $token = Http::asForm()->timeout(10)->post('https://oauth2.googleapis.com/token', [
                'code' => $code,
                'client_id' => config('services.google.client_id'),
                'client_secret' => config('services.google.client_secret'),
                'redirect_uri' => $this->redirectUri(),
                'grant_type' => 'authorization_code',
            ])->throw()->json('access_token');
            $me = Http::withToken((string) $token)->timeout(10)->get('https://openidconnect.googleapis.com/v1/userinfo')->throw()->json();
        } catch (\Illuminate\Http\Client\RequestException|\Illuminate\Http\Client\ConnectionException $e) {
            report($e);

            return null;
        }

        return ! empty($me['sub']) && ! empty($me['email']) && ($me['email_verified'] ?? false) === true ? $me : null;
    }
}

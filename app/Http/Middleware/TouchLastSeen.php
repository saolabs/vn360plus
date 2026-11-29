<?php

namespace App\Http\Middleware;

use App\Modules\User\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Ghi mốc hoạt động của người đang đăng nhập (web hoặc ứng dụng chat), tối đa mỗi phút một lần. */
class TouchLastSeen
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $user = $request->user();
        // Đăng xuất xong thì không ghi lại.
        if ($user instanceof User && ! $request->routeIs('web.auth.logout', 'api.chat.logout')
            && (! $user->last_seen_at || $user->last_seen_at->lt(now()->subMinute()))) {
            User::query()->whereKey($user->getKey())->toBase()->update(['last_seen_at' => now()]);
        }

        return $response;
    }
}

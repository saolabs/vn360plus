<?php

namespace App\Http\Middleware;

use App\Support\SiteSettings;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Công tắc bảo trì ở Admin → Thiết lập → Hệ thống. Người vào được khu quản trị vẫn dùng bình thường. */
class SiteMaintenance
{
    public function handle(Request $request, Closure $next): Response
    {
        $system = SiteSettings::values('system');
        if (! ($system['maintenance_mode'] ?? false)
            || $request->is('admin', 'admin/*', 'dang-nhap', 'dang-xuat', 'system/*')
            || $request->user()?->can('access-admin')) {
            return $next($request);
        }
        $message = ($system['maintenance_message'] ?? '') ?: 'Trang đang bảo trì, bạn quay lại sau nhé.';

        return $request->expectsJson() || $request->header('X-Sao-Response') === 'json'
            ? response()->json(['message' => $message], 503)
            : response()->view('maintenance', ['message' => $message], 503);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SecurityHeadersMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Một URL trả cả trang HTML lẫn JSON cho điều hướng SPA: thiếu hai dòng này, nút Back dựng lại
        // JSON nằm trong cache thành một "trang" toàn chữ.
        $response->setVary(['X-Sao-Response', 'X-One-Response', 'X-Saola-Client', 'X-Saola-View-Revision', 'Accept'], false);
        if ($response instanceof JsonResponse) {
            $response->headers->set('Cache-Control', 'private, no-store');
        }

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        $isHot = file_exists(public_path('hot'));
        $hotScript = $isHot ? ' http://127.0.0.1:5173 http://localhost:5173' : '';
        $hotConnect = $isHot ? ' http://127.0.0.1:5173 http://localhost:5173 ws://127.0.0.1:5173 ws://localhost:5173' : '';

        // Google Tag Manager và GA4 (mã dán ở Admin → Thiết lập), theo hướng dẫn CSP của Google.
        $gtm = 'https://www.googletagmanager.com';
        $gaConnect = 'https://*.googletagmanager.com https://*.google-analytics.com https://*.analytics.google.com';

        $csp = implode('; ', [
            "default-src 'self'",
            "object-src 'none'",
            "base-uri 'self'",
            "frame-ancestors 'self'",
            'frame-src \'self\' https://open.spotify.com https://w.soundcloud.com https://www.youtube-nocookie.com '.$gtm,
            "img-src 'self' data: blob: https:",
            "media-src 'self' blob:",
            "font-src 'self' data:",
            "style-src 'self' 'unsafe-inline'{$hotScript}",
            "script-src 'self' 'unsafe-inline' 'unsafe-eval' {$gtm}{$hotScript}",
            "connect-src 'self' {$gaConnect}{$hotConnect}",
        ]);

        if (! $response->headers->has('Content-Security-Policy')) {
            $response->headers->set('Content-Security-Policy', $csp);
        }

        return $response;
    }
}

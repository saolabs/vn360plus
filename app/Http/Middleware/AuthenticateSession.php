<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateSession
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->header('X-Sao-Response') === 'json' || $request->header('X-One-Response') === 'json') {
            // Laravel validation/auth errors must use the same format as SPA success responses.
            $request->headers->set('Accept', 'application/json');
        }
        Auth::shouldUse('web');

        if (! Auth::guard('web')->check()) {
            $json = $request->expectsJson() || $request->is('api/*')
                || $request->header('X-Sao-Response') === 'json';

            if (! $json && Route::has('login')) {
                return redirect()->guest(route('login'));
            }

            abort(401, 'Authentication required.');
        }

        $response = $next($request);
        $response->headers->set('Cache-Control', 'private, no-store');

        return $response;
    }
}

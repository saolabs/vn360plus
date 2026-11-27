<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureAdminEnabled
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless(config('saola-admin.panel.enabled'), 404);

        return $next($request);
    }
}

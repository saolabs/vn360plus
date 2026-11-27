<?php

namespace App\Http\Middleware;

use App\Support\Site;
use Closure;
use Illuminate\Http\Request;

class SetLocaleFromUrl
{
    public function handle(Request $request, Closure $next)
    {
        [$locale] = Site::resolve($request->path());
        app()->setLocale($locale);

        return $next($request);
    }
}


<?php

use App\Modules\Auth\Http\Controllers\Web\AuthController;
use App\Modules\Auth\Http\Controllers\Web\GoogleController;
use Illuminate\Support\Facades\Route;
use Saola\Core\Support\SPA;
use Saola\Core\System;

// Địa chỉ cũ /u/ten-blog/... chuyển vĩnh viễn sang /ten-blog/...
Route::get('/u/{path}', function (\Illuminate\Http\Request $request, string $path) {
    $query = $request->getQueryString();

    return redirect('/'.ltrim($path, '/').($query ? '?'.$query : ''), 301);
})->where('path', '[A-Za-z0-9].*');

// Ra Google rồi quay về: route Laravel thường, không đưa vào router SPA.
Route::middleware(['web', 'throttle:20,1'])->controller(GoogleController::class)->group(function () {
    Route::get('/auth/google', 'redirect')->name('auth.google');
    Route::get('/auth/google/callback', 'callback')->name('auth.google.callback');
});

SPA::active();
SPA::resetRoutes();
System::context('admin')?->pushLaravelRoute();
System::context('web')?->pushLaravelRoute();
SPA::inactive();

// Expose standard Laravel 'login' route name for AuthenticateSession redirects.
Route::get('/dang-nhap', [AuthController::class, 'showLogin'])
    ->middleware(['web', 'next'])
    ->name('login');

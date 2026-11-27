<?php

use App\Modules\Auth\Http\Controllers\Web\AuthController;
use Illuminate\Support\Facades\Route;
use Saola\Core\Support\SPA;
use Saola\Core\System;

SPA::active();
SPA::resetRoutes();
System::context('admin')?->pushLaravelRoute();
System::context('web')?->pushLaravelRoute();
SPA::inactive();

// Expose standard Laravel 'login' route name for AuthenticateSession redirects.
Route::get('/dang-nhap', [AuthController::class, 'showLogin'])
    ->middleware(['web', 'next'])
    ->name('login');

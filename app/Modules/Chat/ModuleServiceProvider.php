<?php

namespace App\Modules\Chat;

use App\Modules\Chat\Http\Controllers\Api\ChatController;
use Saola\Core\Providers\ModuleServiceProvider as CoreModuleServiceProvider;
use Saola\Core\System;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    public function routes(): void
    {
        System::context('api')->module(['slug' => 'chat', 'prefix' => 'chat', 'priority' => 2])
            ->controller(ChatController::class)
            ->as('chat')
            ->group(function ($module): void {
                $module->post('/token', 'login')->middleware('throttle:20,1')->name('login');
                $module->delete('/token', 'logout')->middleware('auth:sanctum')->name('logout');
                $module->get('/me', 'me')->middleware('auth:sanctum')->name('me');
                $module->get('/friends', 'friends')->middleware(['auth:sanctum', 'throttle:120,1'])->name('friends');
                $module->get('/friends/{username}/messages', 'messages')->middleware(['auth:sanctum', 'throttle:240,1'])->name('messages');
                $module->post('/friends/{username}/messages', 'send')->middleware(['auth:sanctum', 'throttle:60,1'])->name('send');
                $module->post('/friends/{username}/read', 'read')->middleware(['auth:sanctum', 'throttle:120,1'])->name('read');
            });
    }
}

<?php

namespace App\Modules\Chat;

use App\Modules\Chat\Http\Controllers\Api\ChatController;
use App\Modules\Chat\Http\Controllers\Web\ChatPageController;
use Saola\Core\Providers\ModuleServiceProvider as CoreModuleServiceProvider;
use Saola\Core\System;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    public function routes(): void
    {
        // Tiền tố chat-* cho throttle: mặc định Laravel đếm chung mọi đường theo người dùng, nên việc web và
        // Buzz! hỏi tin liên tục sẽ ăn hết lượt gửi (và lượt của các trang khác). Web và API dùng chung bộ đếm.
        System::context('web')->module(['slug' => 'chat', 'prefix' => '/', 'priority' => 2])
            ->controller(ChatPageController::class)
            ->middleware('session.auth')
            ->as('chat')
            ->group(function ($module): void {
                $module->get('/tin-nhan', 'index')->name('index')->viewModule('index');
                // Hội thoại đang mở (id của người bạn): tải lại trang vẫn đúng chỗ, trình duyệt tự mở.
                $module->get('/tin-nhan/{id}', 'index')->where(['id' => '[0-9]+'])->name('conversation')->viewModule('index');
            });

        // Trang web đọc và gửi tin bằng phiên đăng nhập, cùng bộ xử lý với API.
        System::context('web')->module(['slug' => 'chat-data', 'prefix' => '/tin-nhan/du-lieu', 'priority' => 2])
            ->controller(ChatController::class)
            ->middleware('session.auth')
            ->as('chat-data')
            ->group(function ($module): void {
                $module->get('/unread', 'unread')->middleware('throttle:120,1,chat-unread')->name('unread');
                $module->get('/friends', 'friends')->middleware('throttle:120,1,chat-friends')->name('friends');
                $module->get('/friends/{username}/messages', 'messages')->middleware('throttle:240,1,chat-messages')->name('messages');
                $module->post('/friends/{username}/messages', 'send')->middleware('throttle:60,1,chat-send')->name('send');
                $module->post('/friends/{username}/read', 'read')->middleware('throttle:120,1,chat-read')->name('read');
                $module->get('/images/{id}', 'image')->middleware('throttle:240,1,chat-images')->where(['id' => '[0-9]+'])->name('image');
            });

        System::context('api')->module(['slug' => 'chat', 'prefix' => 'chat', 'priority' => 2])
            ->controller(ChatController::class)
            ->as('chat')
            ->group(function ($module): void {
                $module->post('/token', 'login')->middleware('throttle:20,1')->name('login');
                $module->delete('/token', 'logout')->middleware('auth:sanctum')->name('logout');
                $module->get('/me', 'me')->middleware('auth:sanctum')->name('me');
                $module->get('/friends', 'friends')->middleware(['auth:sanctum', 'throttle:120,1,chat-friends'])->name('friends');
                $module->get('/friends/{username}/messages', 'messages')->middleware(['auth:sanctum', 'throttle:240,1,chat-messages'])->name('messages');
                $module->post('/friends/{username}/messages', 'send')->middleware(['auth:sanctum', 'throttle:60,1,chat-send'])->name('send');
                $module->post('/friends/{username}/read', 'read')->middleware(['auth:sanctum', 'throttle:120,1,chat-read'])->name('read');
                $module->get('/images/{id}', 'image')->middleware(['auth:sanctum', 'throttle:240,1,chat-images'])->where(['id' => '[0-9]+'])->name('image');
            });
    }
}

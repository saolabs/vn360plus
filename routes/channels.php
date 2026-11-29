<?php

use App\Modules\Chat\Http\Controllers\Api\ChatController;
use App\Modules\User\Models\User;
use Illuminate\Support\Facades\Broadcast;

// Kênh chat riêng: mỗi người chỉ nghe kênh của chính mình, bằng mã có quyền chat.
Broadcast::channel('chat.{userId}', fn (User $user, string $userId) => (string) $user->getKey() === $userId
    && $user->tokenCan(ChatController::ABILITY), ['guards' => ['sanctum']]);

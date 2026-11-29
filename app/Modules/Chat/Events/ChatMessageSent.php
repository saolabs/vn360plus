<?php

namespace App\Modules\Chat\Events;

use App\Modules\Chat\Models\ChatMessage;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;

/** Đẩy tin mới tới kênh riêng của người nhận và người gửi (để các thiết bị khác của họ cùng thấy). */
class ChatMessageSent implements ShouldBroadcastNow, ShouldDispatchAfterCommit
{
    public function __construct(public ChatMessage $message) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('chat.'.$this->message->recipient_id),
            new PrivateChannel('chat.'.$this->message->sender_id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    public function broadcastWith(): array
    {
        return ['message' => $this->message->toChatArray()];
    }
}

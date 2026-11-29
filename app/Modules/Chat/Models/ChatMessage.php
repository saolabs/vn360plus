<?php

namespace App\Modules\Chat\Models;

use App\Modules\User\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Saola\Core\Models\Model;

class ChatMessage extends Model
{
    public const TEXT = 'text';

    public const BUZZ = 'buzz';

    protected $table = 'chat_messages';

    protected $fillable = ['sender_id', 'recipient_id', 'type', 'body', 'client_id', 'read_at'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    /** Dạng gửi cho ứng dụng chat, dùng chung cho API và socket. */
    public function toChatArray(): array
    {
        return [
            'id' => (int) $this->getKey(),
            'from' => (string) $this->sender?->username,
            'to' => (string) $this->recipient?->username,
            'type' => (string) $this->type,
            'body' => (string) $this->body,
            'client_id' => $this->client_id,
            'sent_at' => $this->created_at?->toIso8601String(),
            'read_at' => $this->read_at?->toIso8601String(),
        ];
    }
}

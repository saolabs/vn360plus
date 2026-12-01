<?php

namespace App\Modules\Chat\Models;

use App\Modules\User\Models\User;
use App\Support\Audibles;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Saola\Core\Models\Model;

class ChatMessage extends Model
{
    public const TEXT = 'text';

    public const BUZZ = 'buzz';

    /** Âm thanh vui: `body` trong bảng là mã, tệp nằm sẵn trên máy chủ. */
    public const AUDIBLE = 'audible';

    /** Ảnh: `body` trong bảng là JSON {path, width, height}, tệp nằm ở kho riêng tư (không có địa chỉ công khai). */
    public const IMAGE = 'image';

    public const IMAGE_DISK = 'local';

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

    /** @return array{path: string, width: int, height: int}|null */
    public function image(): ?array
    {
        $image = $this->type === self::IMAGE ? json_decode((string) $this->body, true) : null;

        return is_array($image) && isset($image['path'], $image['width'], $image['height']) ? $image : null;
    }

    /** Dạng gửi cho ứng dụng chat, dùng chung cho API và socket. */
    public function toChatArray(): array
    {
        $sound = $this->type === self::AUDIBLE ? Audibles::find((string) $this->body) : null;

        $image = $this->image();

        return [
            'id' => (int) $this->getKey(),
            'from' => (string) $this->sender?->username,
            'to' => (string) $this->recipient?->username,
            'type' => (string) $this->type,
            // Ứng dụng chưa biết loại `audible`, `image` vẫn hiện được như một tin chữ; không lộ đường dẫn tệp.
            'body' => match ((string) $this->type) {
                self::AUDIBLE => '♪ '.$sound['name'],
                self::IMAGE => '[Hình ảnh]',
                default => (string) $this->body,
            },
            ...($sound ? ['sound' => $sound] : []),
            ...($image ? ['image' => ['url' => url('/api/chat/images/'.$this->getKey()), 'width' => (int) $image['width'], 'height' => (int) $image['height']]] : []),
            'client_id' => $this->client_id,
            'sent_at' => $this->created_at?->toIso8601String(),
            'read_at' => $this->read_at?->toIso8601String(),
        ];
    }
}

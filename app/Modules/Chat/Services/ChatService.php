<?php

namespace App\Modules\Chat\Services;

use App\Modules\Chat\Events\ChatMessageSent;
use App\Modules\Chat\Models\ChatMessage;
use App\Modules\Friends\Services\FriendServiceInterface;
use App\Modules\User\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Collection;

/** Chat chỉ diễn ra giữa hai người đang là bạn bè; hủy kết bạn là đóng cả lịch sử. */
class ChatService
{
    public function __construct(private FriendServiceInterface $friends) {}

    /** Bạn bè kèm tin cuối và số tin chưa đọc, người vừa nhắn đứng trước. */
    public function friendList(User $me): array
    {
        $ids = $this->friends->friendIds($me);
        $unread = ChatMessage::query()->where('recipient_id', $me->getKey())->whereIn('sender_id', $ids)->whereNull('read_at')
            ->groupBy('sender_id')->selectRaw('sender_id, count(*) as total')->pluck('total', 'sender_id');

        return User::query()->whereKey($ids)->get()->map(function (User $friend) use ($me, $unread): array {
            // ponytail: một truy vấn mỗi bạn cho tin cuối; danh sách bạn lớn thì chuyển sang bảng hội thoại.
            $last = $this->between($me, $friend)->with(['sender', 'recipient'])->orderByDesc('id')->first();

            return [
                ...$this->person($friend),
                'online' => $friend->isOnline(),
                'unread' => (int) ($unread[$friend->getKey()] ?? 0),
                'last_message' => $last?->toChatArray(),
            ];
        })->sortByDesc(fn (array $row) => $row['last_message']['id'] ?? 0)->values()->all();
    }

    public function person(User $user): array
    {
        return [
            'username' => (string) $user->username,
            'name' => $user->effectiveDisplayName(),
            'avatar_url' => url($user->avatarUrl()),
            'status' => (string) ($user->tagline ?? ''),
            'blog_url' => url('/'.$user->username),
        ];
    }

    /** Người bạn theo username; 404 cho cả người lạ lẫn tên không tồn tại để không lộ danh sách tài khoản. */
    public function friend(User $me, string $username): User
    {
        $other = User::query()->where('username', strtolower($username))->first();
        abort_unless($other && $this->friends->areFriends($me, $other), 404);

        return $other;
    }

    /** Tối đa 50 tin cũ hơn `$before`, trả theo thứ tự thời gian. */
    public function history(User $me, User $friend, ?int $before = null, ?int $after = null, int $limit = 50): Collection
    {
        $query = $this->between($me, $friend)->with(['sender', 'recipient']);
        if ($after !== null) {
            return $query->where('id', '>', $after)->orderBy('id')->limit($limit)->get();
        }

        return $query->when($before, fn (Builder $q) => $q->where('id', '<', $before))->orderByDesc('id')->limit($limit)->get()->reverse()->values();
    }

    public function send(User $me, User $friend, string $type, string $body, ?string $clientId): ChatMessage
    {
        $existing = fn () => $clientId === null ? null
            : ChatMessage::query()->where('sender_id', $me->getKey())->where('client_id', $clientId)->first();
        if ($message = $existing()) {
            return $message->load(['sender', 'recipient']);
        }
        try {
            $message = ChatMessage::query()->create([
                'sender_id' => $me->getKey(), 'recipient_id' => $friend->getKey(), 'type' => $type,
                'body' => $type === ChatMessage::BUZZ ? '' : $body, 'client_id' => $clientId,
            ]);
        } catch (UniqueConstraintViolationException $e) {
            return $existing()?->load(['sender', 'recipient']) ?? throw $e;
        }
        $message->load(['sender', 'recipient']);
        // Socket hỏng không được làm hỏng việc gửi: ứng dụng vẫn lấy được tin qua API.
        rescue(fn () => event(new ChatMessageSent($message)));

        return $message;
    }

    public function markRead(User $me, User $friend, int $upTo): int
    {
        return ChatMessage::query()->where('recipient_id', $me->getKey())->where('sender_id', $friend->getKey())
            ->where('id', '<=', $upTo)->whereNull('read_at')->update(['read_at' => now()]);
    }

    private function between(User $a, User $b): Builder
    {
        return ChatMessage::query()->where(fn (Builder $q) => $q
            ->where(fn (Builder $one) => $one->where('sender_id', $a->getKey())->where('recipient_id', $b->getKey()))
            ->orWhere(fn (Builder $two) => $two->where('sender_id', $b->getKey())->where('recipient_id', $a->getKey())));
    }
}

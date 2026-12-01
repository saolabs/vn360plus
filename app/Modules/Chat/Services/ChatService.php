<?php

namespace App\Modules\Chat\Services;

use App\Modules\Chat\Events\ChatMessageSent;
use App\Modules\Chat\Models\ChatMessage;
use App\Modules\Friends\Services\FriendServiceInterface;
use App\Modules\User\Models\User;
use App\Support\Images;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;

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
                'id' => (int) $friend->getKey(),
                ...$this->person($friend),
                'online' => $friend->isOnline(),
                'unread' => (int) ($unread[$friend->getKey()] ?? 0),
                'last_message' => $last?->toChatArray(),
            ];
        })->sortByDesc(fn (array $row) => $row['last_message']['id'] ?? 0)->values()->all();
    }

    /** Số tin chưa đọc từ những người còn là bạn (hủy kết bạn thì lịch sử đóng, không đếm nữa). */
    public function unreadCount(User $me): int
    {
        return ChatMessage::query()->where('recipient_id', $me->getKey())->whereNull('read_at')
            ->whereIn('sender_id', $this->friends->friendIds($me))->count();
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

    /** Gửi ảnh: kiểm tra, nén và cất vào kho riêng tư. */
    public function sendImage(User $me, User $friend, UploadedFile $file, ?string $clientId): ChatMessage
    {
        if ($message = $this->sent($me, $clientId)) {
            return $message; // gửi lại sau khi rớt mạng: không lưu ảnh lần nữa
        }
        $key = 'chat-image:'.$me->getKey();
        foreach ([$key => [10, 60], $key.':day' => [100, 86400]] as $name => [$max, $seconds]) {
            abort_if(RateLimiter::tooManyAttempts($name, $max), 429, 'Bạn gửi quá nhiều ảnh, thử lại sau nhé.');
        }
        $image = Images::store($file, 'chat/'.$me->getKey(), field: 'image', disk: ChatMessage::IMAGE_DISK);
        RateLimiter::hit($key, 60);
        RateLimiter::hit($key.':day', 86400);
        try {
            $message = $this->send($me, $friend, ChatMessage::IMAGE, json_encode(['path' => $image['path'], 'width' => $image['width'], 'height' => $image['height']]), $clientId);
        } catch (\Throwable $e) {
            Storage::disk(ChatMessage::IMAGE_DISK)->delete($image['path']);
            throw $e;
        }
        if (! $message->wasRecentlyCreated) {
            Storage::disk(ChatMessage::IMAGE_DISK)->delete($image['path']); // hai lần gửi trùng chạy song song
        }

        return $message;
    }

    /** Đường dẫn ảnh, chỉ cho hai người trong cuộc khi vẫn còn là bạn (cùng luật với lịch sử). */
    public function imagePath(User $me, int $id): string
    {
        $message = ChatMessage::query()->with(['sender', 'recipient'])->find($id);
        $other = match ((int) $me->getKey()) {
            (int) $message?->sender_id => $message?->recipient,
            (int) $message?->recipient_id => $message?->sender,
            default => null,
        };
        $image = $message?->image();
        abort_unless($image && $other && $this->friends->areFriends($me, $other)
            && Storage::disk(ChatMessage::IMAGE_DISK)->exists($image['path']), 404);

        return $image['path'];
    }

    private function sent(User $me, ?string $clientId): ?ChatMessage
    {
        return $clientId === null ? null
            : ChatMessage::query()->with(['sender', 'recipient'])->where('sender_id', $me->getKey())->where('client_id', $clientId)->first();
    }

    public function send(User $me, User $friend, string $type, string $body, ?string $clientId): ChatMessage
    {
        if ($message = $this->sent($me, $clientId)) {
            return $message;
        }
        try {
            $message = ChatMessage::query()->create([
                'sender_id' => $me->getKey(), 'recipient_id' => $friend->getKey(), 'type' => $type,
                'body' => $type === ChatMessage::BUZZ ? '' : $body, 'client_id' => $clientId,
            ]);
        } catch (UniqueConstraintViolationException $e) {
            return $this->sent($me, $clientId) ?? throw $e;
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

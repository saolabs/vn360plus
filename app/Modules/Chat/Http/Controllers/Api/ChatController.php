<?php

namespace App\Modules\Chat\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Modules\Chat\Models\ChatMessage;
use App\Modules\Chat\Services\ChatService;
use App\Modules\User\Models\User;
use App\Support\Audibles;
use App\Support\Images;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

/** API cho ứng dụng chat (Buzz! Messenger). Hợp đồng: docs/CHAT_API.md. */
class ChatController extends ApiController
{
    public const ABILITY = 'chat';

    public function __construct(private ChatService $chat)
    {
        parent::__construct();
    }

    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'login' => ['required', 'string', 'max:200'],
            'password' => ['required', 'string', 'max:255'],
            'device' => ['required', 'string', 'max:100'],
        ]);
        $login = strtolower(trim($data['login']));
        $key = 'chat-login:'.sha1($login.'|'.$request->ip());
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages(['login' => [trans('y360.auth.throttled')]]);
        }
        $user = User::query()->where(filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username', $login)->first();
        if (! $user || ! Hash::check($data['password'], $user->password)) {
            RateLimiter::hit($key, 60);
            throw ValidationException::withMessages(['login' => ['Sai tài khoản hoặc mật khẩu.']]);
        }
        RateLimiter::clear($key);
        // Mỗi thiết bị một mã; đăng nhập lại trên cùng thiết bị thu hồi mã cũ.
        $user->tokens()->where('name', $data['device'])->delete();
        $token = $user->createToken($data['device'], [self::ABILITY], now()->addDays(90));

        return response()->json(['data' => [
            'token' => $token->plainTextToken,
            'expires_at' => $token->accessToken->expires_at?->toIso8601String(),
            'me' => [...$this->chat->person($user), 'id' => (int) $user->getKey()],
        ]], 201);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['data' => true]);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $this->actor($request);

        return response()->json(['data' => [
            ...$this->chat->person($user), 'id' => (int) $user->getKey(),
            'channel' => 'private-chat.'.$user->getKey(),
            // null khi máy chủ chưa bật socket: ứng dụng dùng `after` để hỏi tin mới.
            'socket' => config('broadcasting.default') === 'reverb' ? [
                'key' => config('broadcasting.connections.reverb.key'),
                'host' => config('broadcasting.connections.reverb.options.host'),
                'port' => (int) config('broadcasting.connections.reverb.options.port'),
                'scheme' => config('broadcasting.connections.reverb.options.scheme'),
                'auth_endpoint' => url('/broadcasting/auth'),
            ] : null,
        ]]);
    }

    public function friends(Request $request): JsonResponse
    {
        return response()->json(['data' => $this->chat->friendList($this->actor($request))]);
    }

    public function unread(Request $request): JsonResponse
    {
        return response()->json(['data' => ['unread' => $this->chat->unreadCount($this->actor($request))]]);
    }

    public function messages(Request $request, string $username): JsonResponse
    {
        $data = $request->validate(['before' => ['sometimes', 'integer', 'min:1'], 'after' => ['sometimes', 'integer', 'min:0']]);
        $me = $this->actor($request);
        $messages = $this->chat->history($me, $this->chat->friend($me, $username),
            isset($data['before']) ? (int) $data['before'] : null, isset($data['after']) ? (int) $data['after'] : null);

        return response()->json(['data' => $messages->map(fn (ChatMessage $m) => $m->toChatArray())->all()]);
    }

    public function send(Request $request, string $username): JsonResponse
    {
        $data = $request->validate([
            'type' => ['sometimes', Rule::in([ChatMessage::TEXT, ChatMessage::BUZZ, ChatMessage::AUDIBLE, ChatMessage::IMAGE])],
            'body' => ['required_unless:type,buzz,image', 'nullable', 'string', 'max:2000',
                Rule::when($request->input('type') === ChatMessage::AUDIBLE, [Rule::in(array_keys(Audibles::all()))])],
            'image' => ['required_if:type,image', ...Images::rules()],
            'client_id' => ['sometimes', 'string', 'max:64'],
        ]);
        $me = $this->actor($request);
        $friend = $this->chat->friend($me, $username);
        $type = $data['type'] ?? ChatMessage::TEXT;
        $message = $type === ChatMessage::IMAGE
            ? $this->chat->sendImage($me, $friend, $request->file('image'), $data['client_id'] ?? null)
            : $this->chat->send($me, $friend, $type, (string) ($data['body'] ?? ''), $data['client_id'] ?? null);

        return response()->json(['data' => $message->toChatArray()], 201);
    }

    /** Ảnh trong hội thoại; trình duyệt và ứng dụng được giữ bản sao riêng vì ảnh không bao giờ đổi. */
    public function image(Request $request, int $id): Response
    {
        $path = $this->chat->imagePath($this->actor($request), $id);

        return Storage::disk(ChatMessage::IMAGE_DISK)->response($path, headers: [
            'Cache-Control' => 'private, max-age=31536000, immutable',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function read(Request $request, string $username): JsonResponse
    {
        $data = $request->validate(['up_to' => ['required', 'integer', 'min:1']]);
        $me = $this->actor($request);

        return response()->json(['data' => ['updated' => $this->chat->markRead($me, $this->chat->friend($me, $username), (int) $data['up_to'])]]);
    }

    private function actor(Request $request): User
    {
        $user = $request->user();
        // Không có mã truy cập nghĩa là phiên web (/tin-nhan); có mã thì mã phải có quyền chat.
        abort_unless($user instanceof User && ($user->currentAccessToken() === null || $user->tokenCan(self::ABILITY)), 403);

        return $user;
    }
}

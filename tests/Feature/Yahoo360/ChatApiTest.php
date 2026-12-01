<?php

use App\Modules\Chat\Events\ChatMessageSent;
use App\Modules\Chat\Models\ChatMessage;
use App\Modules\Friends\Models\Friendship;
use App\Modules\User\Models\User;
use App\Support\Audibles;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    [$this->an, $this->binh, $this->la] = [
        User::factory()->create(['username' => 'an', 'password' => 'mat-khau-an']),
        User::factory()->create(['username' => 'binh', 'password' => 'mat-khau-binh']),
        User::factory()->create(['username' => 'nguoi_la', 'password' => 'mat-khau-la']),
    ];
    Friendship::query()->create(['requester_id' => $this->an->id, 'addressee_id' => $this->binh->id, 'status' => Friendship::STATUS_ACCEPTED]);
    $this->login = function (string $login, string $password) {
        app('auth')->forgetGuards();
        $token = $this->postJson('/api/chat/token', ['login' => $login, 'password' => $password, 'device' => 'test'])->assertCreated()->json('data.token');

        return function () use ($token) {
            app('auth')->forgetGuards();

            return $this->withToken($token);
        };
    };
});

it('issues a chat token only for the right password and revokes it', function () {
    $this->postJson('/api/chat/token', ['login' => 'an', 'password' => 'sai', 'device' => 'x'])->assertStatus(422);
    $this->getJson('/api/chat/friends')->assertUnauthorized();
    $an = ($this->login)('an', 'mat-khau-an');
    $an()->getJson('/api/chat/me')->assertOk()->assertJsonPath('data.username', 'an')->assertJsonPath('data.socket', null);
    // Mã không có quyền chat thì bị từ chối.
    $other = $this->an->createToken('khac', ['doc'])->plainTextToken;
    app('auth')->forgetGuards();
    $this->withToken($other)->getJson('/api/chat/friends')->assertForbidden();
    $an()->deleteJson('/api/chat/token')->assertOk();
    $an()->getJson('/api/chat/me')->assertUnauthorized();
});

it('sends an audible by id without storing a file', function () {
    $an = ($this->login)('an', 'mat-khau-an');
    $sent = $an()->postJson('/api/chat/friends/binh/messages', ['type' => 'audible', 'body' => 'yodel'])->assertCreated()
        ->assertJsonPath('data.type', 'audible')->assertJsonPath('data.body', '♪ Yahoo!')->assertJsonPath('data.sound.id', 'yodel')->json('data');
    expect(ChatMessage::query()->find($sent['id'])->body)->toBe('yodel');
    foreach (['khong-co', '../x', ''] as $bad) {
        $an()->postJson('/api/chat/friends/binh/messages', ['type' => 'audible', 'body' => $bad])->assertStatus(422);
    }
    foreach (array_keys(Audibles::all()) as $id) {
        expect(public_path("static/saola/sounds/{$id}.mp3"))->toBeFile();
    }
});

it('keeps chat images private to the two friends', function () {
    Storage::fake(ChatMessage::IMAGE_DISK);
    Storage::fake('public');
    $an = ($this->login)('an', 'mat-khau-an');
    $post = fn ($file, $id) => $an()->post('/api/chat/friends/binh/messages', ['type' => 'image', 'image' => $file, 'client_id' => $id], ['Accept' => 'application/json']);
    $sent = $post(UploadedFile::fake()->image('a.jpg', 2400, 1200), 'anh-1')->assertCreated()
        ->assertJsonPath('data.body', '[Hình ảnh]')->assertJsonPath('data.image.width', 1920)->assertJsonPath('data.image.height', 960)->json('data');
    $post(UploadedFile::fake()->image('a.jpg'), 'anh-1')->assertCreated()->assertJsonPath('data.id', $sent['id']);
    expect(Storage::disk(ChatMessage::IMAGE_DISK)->allFiles())->toHaveCount(1)->and(Storage::disk('public')->allFiles())->toBe([])
        ->and(json_encode($sent))->not->toContain('.webp');
    $post(UploadedFile::fake()->createWithContent('b.png', '<?php echo 1;'), 'anh-2')->assertStatus(422);
    $an()->postJson('/api/chat/friends/binh/messages', ['type' => 'image', 'body' => '{"path":"../.env","width":1,"height":1}'])->assertStatus(422);
    $an()->post('/api/chat/friends/nguoi_la/messages', ['type' => 'image', 'image' => UploadedFile::fake()->image('c.jpg')], ['Accept' => 'application/json'])->assertNotFound();

    $url = '/api/chat/images/'.$sent['id'];
    $an()->get($url)->assertOk()->assertHeader('Content-Type', 'image/webp');
    $binh = ($this->login)('binh', 'mat-khau-binh');
    $binh()->get($url)->assertOk();
    ($this->login)('nguoi_la', 'mat-khau-la')()->getJson($url)->assertNotFound();
    app('auth')->forgetGuards();
    $this->withoutToken()->getJson($url)->assertUnauthorized();
    auth()->shouldUse('web');
    $this->actingAs($this->binh, 'web')->get('/tin-nhan/du-lieu/images/'.$sent['id'])->assertOk();
    Friendship::query()->delete();
    $binh()->getJson($url)->assertNotFound();
});

it('limits how many chat images one member sends', function () {
    Storage::fake(ChatMessage::IMAGE_DISK);
    $an = ($this->login)('an', 'mat-khau-an');
    $post = fn () => $an()->post('/api/chat/friends/binh/messages', ['type' => 'image', 'image' => UploadedFile::fake()->image('a.gif', 5, 5)], ['Accept' => 'application/json']);
    for ($i = 0; $i < 10; $i++) {
        $post()->assertCreated();
    }
    $post()->assertStatus(429);
    $an()->postJson('/api/chat/friends/binh/messages', ['body' => 'chữ vẫn gửi được'])->assertCreated();
});

it('lets friends exchange messages and buzz, once per client id', function () {
    Event::fake([ChatMessageSent::class]);
    $an = ($this->login)('an', 'mat-khau-an');
    $first = $an()->postJson('/api/chat/friends/binh/messages', ['body' => '<b>chào</b>', 'client_id' => 'c1'])->assertCreated()->json('data');
    $an()->postJson('/api/chat/friends/binh/messages', ['body' => 'gửi lại', 'client_id' => 'c1'])->assertCreated()->assertJsonPath('data.id', $first['id']);
    $an()->postJson('/api/chat/friends/binh/messages', ['type' => 'buzz'])->assertCreated()->assertJsonPath('data.type', 'buzz');
    $an()->postJson('/api/chat/friends/binh/messages', ['body' => ''])->assertStatus(422);
    expect(ChatMessage::query()->count())->toBe(2);
    Event::assertDispatchedTimes(ChatMessageSent::class, 2);
    Event::assertDispatched(ChatMessageSent::class, fn ($e) => collect($e->broadcastOn())->map->name->all() === ['private-chat.'.$this->binh->id, 'private-chat.'.$this->an->id]);

    $binh = ($this->login)('binh', 'mat-khau-binh');
    $binh()->getJson('/api/chat/friends')->assertOk()->assertJsonPath('data.0.username', 'an')->assertJsonPath('data.0.unread', 2);
    $list = $binh()->getJson('/api/chat/friends/an/messages')->assertOk()->json('data');
    expect($list[0]['body'])->toBe('<b>chào</b>')->and($list[1]['type'])->toBe('buzz');
    $binh()->getJson('/api/chat/friends/an/messages?after='.$list[0]['id'])->assertJsonCount(1, 'data');
    $binh()->postJson('/api/chat/friends/an/read', ['up_to' => $list[1]['id']])->assertJsonPath('data.updated', 2);
});

it('never opens a conversation with a stranger, and unfriending closes it', function () {
    $la = ($this->login)('nguoi_la', 'mat-khau-la');
    $la()->postJson('/api/chat/friends/an/messages', ['body' => 'spam'])->assertNotFound();
    $la()->getJson('/api/chat/friends/an/messages')->assertNotFound();
    $la()->getJson('/api/chat/friends')->assertJsonCount(0, 'data');
    Friendship::query()->delete();
    $an = ($this->login)('an', 'mat-khau-an');
    $an()->getJson('/api/chat/friends/binh/messages')->assertNotFound();
    expect(ChatMessage::query()->count())->toBe(0);
});

it('signs the private socket channel only for its owner with a chat token', function () {
    config(['broadcasting.default' => 'reverb', 'broadcasting.connections.reverb.key' => 'k-test', 'broadcasting.connections.reverb.secret' => 's-test', 'broadcasting.connections.reverb.app_id' => '1']);
    require base_path('routes/channels.php'); // đăng ký lại kênh cho broadcaster vừa đổi
    $an = ($this->login)('an', 'mat-khau-an');
    $auth = fn ($client, int $id) => $client->postJson('/broadcasting/auth', ['socket_id' => '1.2', 'channel_name' => "private-chat.{$id}"]);

    $auth($an(), $this->an->id)->assertOk()->assertJsonPath('auth', fn (string $v) => str_starts_with($v, 'k-test:'));
    $auth($an(), $this->binh->id)->assertForbidden();
    $readOnly = $this->an->createToken('khac', ['doc'])->plainTextToken;
    app('auth')->forgetGuards();
    $auth($this->withToken($readOnly), $this->an->id)->assertForbidden();
    app('auth')->forgetGuards();
    $this->flushHeaders();
    $auth($this, $this->an->id)->assertUnauthorized();
});

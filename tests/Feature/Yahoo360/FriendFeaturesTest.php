<?php

use App\Modules\Blog\Models\Post;
use App\Modules\Blog\Services\PostServiceInterface;
use App\Modules\Friends\Models\Friendship;
use App\Modules\Friends\Services\BlockService;
use App\Modules\Home\Services\NotificationService;
use App\Modules\User\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->me = User::factory()->create(['username' => 'chu_nha', 'email' => 'chu@vn360.test', 'password' => 'matkhau-cu-1']);
    $this->kin = User::factory()->create(['username' => 'nguoi_nha']);
    $this->pal = User::factory()->create(['username' => 'ban_thuong']);
    foreach ([$this->kin, $this->pal] as $friend) {
        Friendship::query()->create(['requester_id' => $friend->id, 'addressee_id' => $this->me->id, 'status' => Friendship::STATUS_ACCEPTED]);
    }
    $this->makePost = fn (string $title, string $visibility) => app(PostServiceInterface::class)
        ->createPost($this->me, ['title' => $title, 'content_html' => '<p>x</p>', 'visibility' => $visibility, 'allow_comments' => true]);
});

it('shows circle posts only to friends placed in that circle', function () {
    $post = ($this->makePost)('Chuyện Trong Nhà', 'family');
    $this->actingAs($this->me)->put('/ban-be/nguoi_nha/nhom', ['circle' => 'family'])->assertRedirect();
    $this->put('/ban-be/ban_thuong/nhom', ['circle' => 'close'])->assertRedirect();
    $sees = fn (?User $who) => Post::query()->visibleTo($who)->whereKey($post->id)->exists();

    expect($sees($this->me))->toBeTrue()->and($sees($this->kin))->toBeTrue()
        ->and($sees($this->pal))->toBeFalse()->and($sees(null))->toBeFalse();
    $this->actingAs($this->kin)->get($post->url())->assertOk();
    $this->actingAs($this->pal)->get($post->url())->assertNotFound();

    // Hủy kết bạn thì mất quyền, và nhóm cũng bị xóa.
    $friendship = Friendship::query()->where('requester_id', $this->kin->id)->first();
    $this->actingAs($this->me)->delete('/ban-be/'.$friendship->id)->assertRedirect();
    expect($sees($this->kin))->toBeFalse()->and(app(BlockService::class)->circleOf($this->me->id, $this->kin->id))->toBe('');
});

it('stops a blocked person from every kind of interaction until unblocked', function () {
    $post = ($this->makePost)('Bài Mở', 'public');
    $this->actingAs($this->me)->post('/blast', ['content' => 'Đang vui', 'icon' => 'smile', 'mood_type' => 'spoken']);
    $blast = $this->me->blasts()->first();
    $this->get('/chu_nha'); // tạo blog
    $this->post('/ban-be/ban_thuong/chan')->assertRedirect();
    expect(Friendship::query()->where('requester_id', $this->pal->id)->exists())->toBeFalse();

    $this->actingAs($this->pal);
    $this->post("/blog/{$post->id}/binh-luan", ['content' => 'chen vào'])->assertForbidden();
    $this->post('/chu_nha/guestbook', ['content' => 'chen vào'])->assertForbidden();
    $this->post("/blast/{$blast->id}/tra-loi", ['content' => 'chen vào'])->assertForbidden();
    $this->post('/ban-be/chu_nha')->assertForbidden();
    // Chiều ngược lại cũng không gửi lời mời được.
    $this->actingAs($this->me)->post('/ban-be/ban_thuong')->assertForbidden();

    $this->delete('/ban-be/ban_thuong/chan')->assertRedirect();
    $this->actingAs($this->pal)->post("/blast/{$blast->id}/tra-loi", ['content' => 'chào lại'])->assertRedirect();
});

it('takes replies on a blast and lets the owner remove them', function () {
    $this->actingAs($this->me)->post('/blast', ['content' => 'Ai đi cà phê?', 'icon' => 'smile', 'mood_type' => 'spoken']);
    $blast = $this->me->blasts()->first();
    $this->actingAs($this->kin)->post("/blast/{$blast->id}/tra-loi", ['content' => 'Mình đi 🙂'])->assertRedirect("/blast/{$blast->id}");
    $this->get("/blast/{$blast->id}")->assertOk()->assertSee('Mình đi 🙂');
    $id = $blast->replies()->value('id');
    $this->actingAs($this->pal)->delete("/blast-tra-loi/{$id}")->assertForbidden();
    $this->actingAs($this->me)->delete("/blast-tra-loi/{$id}")->assertRedirect();
    expect($blast->replies()->count())->toBe(0);
});

it('counts notifications until the owner opens them', function () {
    $post = ($this->makePost)('Bài Có Lời Bình', 'public');
    $this->actingAs($this->kin)->post("/blog/{$post->id}/binh-luan", ['content' => 'Hay quá'])->assertRedirect();
    $comment = $post->comments()->first();
    $this->actingAs($this->me)->post("/blog/{$post->id}/binh-luan", ['content' => 'Cảm ơn nha', 'parent_id' => $comment->id]);
    $stranger = User::factory()->create(['username' => 'nguoi_la']);
    $this->actingAs($stranger)->post('/ban-be/chu_nha')->assertRedirect();
    $service = app(NotificationService::class);

    expect($service->unread($this->me->fresh()))->toBe(2)
        ->and(array_column($service->recent($this->kin, 30, true), 'action'))->toBe(['trả lời bình luận của bạn ở bài “Bài Có Lời Bình”']);

    $this->actingAs($this->me)->getJson('/thong-bao')->assertOk()
        ->assertJsonPath('data.authUser.unread', 0)->assertJsonPath('data.notices.0.new', true)->assertJsonCount(2, 'data.notices');
    expect($service->unread($this->me->fresh()))->toBe(0);
    $this->travel(1)->minutes();
    $this->actingAs($this->pal)->post("/blog/{$post->id}/binh-luan", ['content' => 'Mới nè']);
    expect($service->unread($this->me->fresh()))->toBe(1);
});

it('changes the password only with the current one', function () {
    $this->me->createToken('chat', ['chat']);
    $this->actingAs($this->me)->put('/cai-dat/mat-khau', ['current_password' => 'sai-bet', 'password' => 'matkhau-moi-1', 'password_confirmation' => 'matkhau-moi-1'])
        ->assertSessionHasErrors('current_password');
    $this->put('/cai-dat/mat-khau', ['current_password' => 'matkhau-cu-1', 'password' => 'matkhau-moi-1', 'password_confirmation' => 'matkhau-moi-1'])
        ->assertSessionHasNoErrors();
    expect(Hash::check('matkhau-moi-1', $this->me->fresh()->password))->toBeTrue()->and($this->me->tokens()->count())->toBe(0);
});

it('resets a forgotten password by emailed link, once, without revealing who has an account', function () {
    Notification::fake();
    $a = $this->post('/quen-mat-khau', ['email' => 'chu@vn360.test'])->assertRedirect('/quen-mat-khau')->getSession()->get('status');
    $b = $this->post('/quen-mat-khau', ['email' => 'khong-co@vn360.test'])->assertRedirect('/quen-mat-khau')->getSession()->get('status');
    expect($a)->toBe($b);
    Notification::assertSentTo($this->me, ResetPassword::class, function (ResetPassword $mail) {
        $url = $mail->toMail($this->me)->actionUrl;

        return str_starts_with($url, rtrim(config('app.url'), '/').'/dat-lai-mat-khau?token=');
    });

    $token = Password::createToken($this->me);
    $data = ['token' => $token, 'email' => 'chu@vn360.test', 'password' => 'matkhau-moi-2', 'password_confirmation' => 'matkhau-moi-2'];
    $this->get('/dat-lai-mat-khau?token='.$token.'&email=chu@vn360.test')->assertOk();
    $this->post('/dat-lai-mat-khau', $data)->assertRedirect('/dang-nhap');
    expect(Hash::check('matkhau-moi-2', $this->me->fresh()->password))->toBeTrue();
    $this->post('/dat-lai-mat-khau', $data)->assertSessionHasErrors('email');
});

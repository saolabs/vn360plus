<?php

use App\Modules\Friends\Models\Friendship;
use App\Modules\Friends\Services\BlockService;
use App\Modules\Groups\Models\Group;
use App\Modules\Home\Services\NotificationService;
use App\Modules\Reviews\Models\Review;
use App\Modules\User\Models\User;
use App\Support\Emoticons;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->me = User::factory()->create(['username' => 'chu_nha']);
    $this->pal = User::factory()->create(['username' => 'ban_be']);
    $this->other = User::factory()->create(['username' => 'nguoi_la']);
    Friendship::query()->create(['requester_id' => $this->pal->id, 'addressee_id' => $this->me->id, 'status' => Friendship::STATUS_ACCEPTED]);
});

it('lets members post in a group, notifies the author and gives the owner the broom', function () {
    $this->actingAs($this->me)->post('/nhom', ['name' => 'Hội Mê Cà Phê'])->assertRedirect('/nhom/hoi-me-ca-phe');
    $this->post('/nhom', ['name' => 'Hội mê cà phê'])->assertRedirect('/nhom/hoi-me-ca-phe-2');
    $base = '/nhom/hoi-me-ca-phe';
    $this->actingAs($this->pal)->post("$base/chu-de", ['title' => 'Quán nào ngon', 'content' => 'x'])->assertForbidden();
    $this->post("$base/tham-gia")->assertRedirect();
    $this->post("$base/chu-de", ['title' => 'Quán nào ngon', 'content' => 'Chỉ mình với :D'])->assertRedirect();
    $topic = Group::query()->where('slug', 'hoi-me-ca-phe')->first()->topics()->first();
    $this->actingAs($this->me)->post("$base/chu-de/{$topic->id}/tra-loi", ['content' => 'Quán đầu hẻm'])->assertRedirect();
    expect(array_column(app(NotificationService::class)->recent($this->pal), 'action'))->toContain('trả lời chủ đề “Quán nào ngon”');
    auth()->logout();
    $this->get("$base/chu-de/{$topic->id}")->assertOk()->assertSee('Quán đầu hẻm')->assertSee('emoticons/4.gif', false);

    $this->actingAs($this->other)->delete("/nhom-chu-de/{$topic->id}")->assertForbidden();
    $this->delete($base)->assertForbidden();
    app(BlockService::class)->block($this->me, $this->other);
    $this->post("$base/tham-gia")->assertForbidden();
    $this->actingAs($this->me)->delete("$base/tham-gia")->assertStatus(422);
    $this->delete("/nhom-chu-de/{$topic->id}")->assertRedirect();
    expect($topic->fresh())->toBeNull();
});

it('shows a testimonial only after the profile owner approves it', function () {
    $this->actingAs($this->other)->post('/chu_nha/loi-gioi-thieu', ['content' => 'lạ'])->assertForbidden();
    $this->actingAs($this->pal)->post('/chu_nha/loi-gioi-thieu', ['content' => 'Bạn rất tốt bụng'])->assertRedirect();
    $seen = fn (?User $who) => count(($who ? $this->actingAs($who) : $this)->getJson('/chu_nha/profile')->json('data.testimonials'));
    expect($seen($this->pal))->toBe(1)->and($seen($this->other))->toBe(0)->and($seen($this->me))->toBe(1)
        ->and(array_column(app(NotificationService::class)->recent($this->me->fresh()), 'action'))->toContain('viết lời giới thiệu chờ bạn duyệt');
    $id = $this->actingAs($this->me)->getJson('/chu_nha/profile')->json('data.testimonials.0.id');
    $this->actingAs($this->pal)->put("/loi-gioi-thieu/{$id}")->assertForbidden();
    $this->actingAs($this->me)->put("/loi-gioi-thieu/{$id}")->assertRedirect();
    expect($seen($this->other))->toBe(1);
    // Viết lại thì phải duyệt lại.
    $this->actingAs($this->pal)->post('/chu_nha/loi-gioi-thieu', ['content' => 'Sửa lời'])->assertRedirect();
    expect($seen($this->other))->toBe(0);
    $this->actingAs($this->other)->delete("/loi-gioi-thieu/{$id}")->assertForbidden();
});

it('publishes star reviews, filters them and lets only the writer remove one', function () {
    $this->actingAs($this->me)->post('/danh-gia', ['kind' => 'movie', 'title' => 'Phim Hay', 'rating' => 6, 'content' => 'x'])->assertSessionHasErrors('rating');
    $this->post('/danh-gia', ['kind' => 'movie', 'title' => 'Phim Hay', 'rating' => 4, 'content' => 'Xem đi'])->assertRedirect('/danh-gia');
    auth()->logout();
    $this->getJson('/danh-gia?loai=movie')->assertJsonPath('data.reviews.0.stars', '★★★★☆');
    $this->getJson('/danh-gia?loai=book')->assertJsonCount(0, 'data.reviews');
    $this->getJson('/danh-gia?cua=chu_nha')->assertJsonCount(1, 'data.reviews');
    $id = Review::query()->value('id');
    $this->actingAs($this->other)->delete("/danh-gia/{$id}")->assertForbidden();
    $this->actingAs($this->me)->delete("/danh-gia/{$id}")->assertRedirect();
});

it('shows online status to friends only, and not when hidden or logged out', function () {
    $this->actingAs($this->me)->get('/')->assertOk();
    expect($this->me->fresh()->isOnline())->toBeTrue();
    $online = fn (User $who) => $this->actingAs($who)->getJson('/chu_nha')->json('data.ownerOnline');
    expect($online($this->pal))->toBeTrue()->and($online($this->other))->toBeFalse();
    $this->actingAs($this->pal)->getJson('/ban-be')->assertJsonPath('data.friends.0.online', true);

    $this->actingAs($this->me)->put('/cai-dat', ['display_name' => 'Chủ Nhà', 'theme' => 'classic', 'show_online' => '0'])->assertSessionHasNoErrors();
    expect($online($this->pal))->toBeFalse();
    $this->me->forceFill(['show_online' => true])->save();
    expect($online($this->pal))->toBeTrue();
    $this->actingAs($this->me->fresh())->post('/dang-xuat')->assertRedirect();
    expect($this->me->fresh()->isOnline())->toBeFalse();
});

it('turns Yahoo codes into pictures without opening a hole for HTML', function () {
    expect(Emoticons::text(':)) rồi =)) và :)'))->toContain('emoticons/21.gif')->toContain('emoticons/24.gif')->toContain('emoticons/1.gif')
        ->and(Emoticons::text('<script>x</script> :)'))->not->toContain('<script>')->toContain('&lt;script&gt;')
        ->and(Emoticons::text('>:) cười'))->toContain('emoticons/19.gif');
    foreach (['xem http://a.vn/x:D nhé', 'MAX(a) và (năm 2008)', 'tỉ số 10:0', 'chú thích (*) và mục (1)'] as $plain) {
        expect(Emoticons::text($plain))->not->toContain('<img');
    }
    $html = Emoticons::html('<p>vui :) <a href="http://a.vn/:)">link</a></p>');
    expect(substr_count($html, '<img'))->toBe(1)->and($html)->toContain('href="http://a.vn/:)"');
});

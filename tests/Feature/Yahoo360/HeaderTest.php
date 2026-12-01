<?php

use App\Modules\Chat\Models\ChatMessage;
use App\Modules\Friends\Models\Friendship;
use App\Modules\User\Models\User;
use App\Support\Emoticons;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('counts unread messages from friends only, for the header badge', function () {
    [$me, $friend, $stranger] = User::factory()->count(3)->create()->all();
    Friendship::query()->create(['requester_id' => $friend->id, 'addressee_id' => $me->id, 'status' => Friendship::STATUS_ACCEPTED]);
    foreach ([[$friend, null], [$friend, now()], [$stranger, null]] as [$sender, $readAt]) {
        ChatMessage::query()->create(['sender_id' => $sender->id, 'recipient_id' => $me->id, 'type' => 'text', 'body' => 'chào', 'read_at' => $readAt]);
    }

    $this->actingAs($me)->getJson('/tin-nhan/du-lieu/unread')->assertOk()->assertJsonPath('data.unread', 1);
    $this->get('/gioi-thieu')->assertSee('data-unread-messages="1"', false);
});

it('prefers the longest emoticon code, reading left to right', function () {
    expect(substr_count(Emoticons::text(':)) :) =))'), '<img'))->toBe(3)
        ->and(Emoticons::text(':))'))->toContain('alt=":))"')
        ->and(Emoticons::text('=))'))->toContain('alt="=))"');
});

it('shows emoticons in blast reply notifications without eating codes that contain angle brackets', function () {
    [$me, $other] = User::factory()->count(2)->create()->all();
    $blast = \App\Modules\Blast\Models\Blast::query()->create(['user_id' => $me->id, 'content' => 'alo', 'type' => 'spoken']);
    $blast->replies()->create(['user_id' => $other->id, 'content' => '=)) >:D< <b>x</b>']);

    $html = app(\App\Modules\Home\Services\NotificationService::class)->recent($me)[0]['text_html'];

    expect(substr_count($html, '<img'))->toBe(2)->and($html)->toContain('&lt;b&gt;x&lt;/b&gt;');
});

it('serves a conversation address and tells the client each friend id', function () {
    [$me, $friend] = User::factory()->count(2)->create()->all();
    Friendship::query()->create(['requester_id' => $friend->id, 'addressee_id' => $me->id, 'status' => Friendship::STATUS_ACCEPTED]);

    $this->actingAs($me)->get('/tin-nhan/'.$friend->id)->assertOk()->assertSee('data-chat', false);
    $this->getJson('/tin-nhan/du-lieu/friends')->assertJsonPath('data.0.id', $friend->id);
    $this->get('/tin-nhan/khong-phai-so')->assertNotFound();
});

<?php

use App\Modules\Friends\Models\Friendship;
use App\Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;

uses(RefreshDatabase::class);

it('lets a logged-in member chat with friends from the web page only', function () {
    Event::fake();
    [$an, $binh] = [User::factory()->create(['username' => 'an']), User::factory()->create(['username' => 'binh'])];
    User::factory()->create(['username' => 'nguoi_la']);
    Friendship::query()->create(['requester_id' => $an->id, 'addressee_id' => $binh->id, 'status' => Friendship::STATUS_ACCEPTED]);

    $this->get('/tin-nhan')->assertRedirect('/dang-nhap');
    $this->getJson('/tin-nhan/du-lieu/friends')->assertUnauthorized();

    $this->actingAs($an)->get('/tin-nhan')->assertOk()->assertSee('data-chat', false);
    $this->getJson('/tin-nhan/du-lieu/friends')->assertOk()->assertJsonPath('data.0.username', 'binh');
    $id = $this->postJson('/tin-nhan/du-lieu/friends/binh/messages', ['body' => 'chào'])->assertCreated()->json('data.id');
    $this->getJson('/tin-nhan/du-lieu/friends/nguoi_la/messages')->assertNotFound();

    $this->actingAs($binh)->getJson('/tin-nhan/du-lieu/friends/an/messages')->assertJsonPath('data.0.body', 'chào');
    $this->postJson('/tin-nhan/du-lieu/friends/an/read', ['up_to' => $id])->assertJsonPath('data.updated', 1);
});

it('does not let polling for messages use up the send limit', function () {
    Event::fake();
    [$an, $binh] = [User::factory()->create(['username' => 'an']), User::factory()->create(['username' => 'binh'])];
    Friendship::query()->create(['requester_id' => $an->id, 'addressee_id' => $binh->id, 'status' => Friendship::STATUS_ACCEPTED]);

    $this->actingAs($an);
    for ($i = 0; $i < 70; $i++) {
        $this->getJson('/tin-nhan/du-lieu/friends/binh/messages?after=0')->assertOk();
    }
    $this->postJson('/tin-nhan/du-lieu/friends/binh/messages', ['body' => 'vẫn gửi được'])->assertCreated();
});

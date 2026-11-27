<?php

use App\Modules\Friends\Models\Friendship;
use App\Modules\Friends\Services\FriendServiceInterface;
use App\Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('friend request lifecycle and authorization', function () {
    $alice = User::factory()->create(['username' => 'alice360']);
    $bob = User::factory()->create(['username' => 'bob360']);
    $eve = User::factory()->create(['username' => 'eve360']);

    $friendService = app(FriendServiceInterface::class);

    $this->actingAs($alice)
        ->post('/ban-be/bob360')
        ->assertRedirect();

    $friendship = Friendship::query()->firstOrFail();
    expect($friendship->status)->toBe(Friendship::STATUS_PENDING);
    expect($friendService->areFriends($alice, $bob))->toBeFalse();

    // Third party cannot accept
    $this->actingAs($eve)
        ->post('/ban-be/'.$friendship->getKey().'/chap-nhan')
        ->assertForbidden();

    // Requester cannot accept own request
    $this->actingAs($alice)
        ->post('/ban-be/'.$friendship->getKey().'/chap-nhan')
        ->assertForbidden();

    // Addressee accepts
    $this->actingAs($bob)
        ->post('/ban-be/'.$friendship->getKey().'/chap-nhan')
        ->assertRedirect();

    expect($friendService->areFriends($alice, $bob))->toBeTrue();

    // Friends list page renders
    $this->actingAs($alice)
        ->get('/ban-be')
        ->assertOk()
        ->assertSee('bob360');

    // Unfriend
    $this->actingAs($alice)
        ->delete('/ban-be/'.$friendship->getKey())
        ->assertRedirect();

    expect($friendService->areFriends($alice, $bob))->toBeFalse();
});

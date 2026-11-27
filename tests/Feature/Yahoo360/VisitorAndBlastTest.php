<?php

use App\Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('visitor tracking records unique logged-in visitors only', function () {
    $owner = User::factory()->create(['username' => 'host360']);
    $visitor = User::factory()->create(['username' => 'guest360', 'display_name' => 'Khách Thân Thiết']);

    // Guest visit is not recorded
    $this->get('/u/host360')->assertOk();
    $this->assertDatabaseCount('profile_visits', 0);

    // Owner visiting own profile is not recorded
    $this->actingAs($owner)->get('/u/host360')->assertOk();
    $this->assertDatabaseCount('profile_visits', 0);

    // Logged-in visitor recorded once (updated on repeat)
    $this->actingAs($visitor)->get('/u/host360')->assertOk()->assertSee('Khách Thân Thiết');
    $this->actingAs($visitor)->get('/u/host360')->assertOk();
    $this->assertDatabaseCount('profile_visits', 1);
    $this->assertDatabaseHas('profile_visits', [
        'profile_user_id' => $owner->getKey(),
        'visitor_id' => $visitor->getKey(),
    ]);
});

test('blast validates length and renders latest blast on profile', function () {
    $user = User::factory()->create(['username' => 'blast_user']);

    $this->actingAs($user)
        ->post('/blast', [
            'content' => str_repeat('a', 151),
            'icon' => 'smile',
        ])
        ->assertSessionHasErrors('content');

    $this->actingAs($user)
        ->post('/blast', [
            'content' => 'Hôm nay trời đẹp quá!',
            'icon' => 'coffee',
        ])
        ->assertRedirect();

    $this->get('/u/blast_user')
        ->assertOk()
        ->assertSee('Hôm nay trời đẹp quá!');
});

<?php

use App\Modules\Blog\Models\Post;
use App\Modules\Blog\Services\PostServiceInterface;
use App\Modules\Comments\Models\Comment;
use App\Modules\Friends\Models\Friendship;
use App\Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('comment permissions and deletion rules work properly', function () {
    $owner = User::factory()->create(['username' => 'comment_owner']);
    $friend = User::factory()->create(['username' => 'comment_friend']);
    $stranger = User::factory()->create(['username' => 'comment_stranger']);

    Friendship::create([
        'requester_id' => $owner->getKey(),
        'addressee_id' => $friend->getKey(),
        'status' => Friendship::STATUS_ACCEPTED,
    ]);

    $posts = app(PostServiceInterface::class);
    $friendsPost = $posts->createPost($owner, [
        'title' => 'Bài cho bạn bè bình luận',
        'content_html' => '<p>Hello</p>',
        'visibility' => Post::VISIBILITY_FRIENDS,
        'allow_comments' => true,
    ]);
    $lockedPost = $posts->createPost($owner, [
        'title' => 'Bài khóa bình luận',
        'content_html' => '<p>Locked</p>',
        'visibility' => Post::VISIBILITY_PUBLIC,
        'allow_comments' => false,
    ]);

    // Guest redirected to login
    $this->post('/blog/'.$friendsPost->getKey().'/binh-luan', ['content' => 'Guest'])
        ->assertRedirect('/dang-nhap');

    // Stranger cannot comment on friends-only post
    $this->actingAs($stranger)
        ->post('/blog/'.$friendsPost->getKey().'/binh-luan', ['content' => 'Stranger'])
        ->assertNotFound();

    // Friend can comment
    $this->actingAs($friend)
        ->post('/blog/'.$friendsPost->getKey().'/binh-luan', ['content' => 'Bình luận từ bạn bè'])
        ->assertRedirect($friendsPost->url().'#comments');

    $comment = Comment::query()->firstOrFail();

    // Disabled comments -> 403
    $this->actingAs($friend)
        ->post('/blog/'.$lockedPost->getKey().'/binh-luan', ['content' => 'Locked'])
        ->assertForbidden();

    // Third user cannot delete
    $this->actingAs($stranger)
        ->delete('/binh-luan/'.$comment->getKey())
        ->assertForbidden();

    // Comment author can delete
    $this->actingAs($friend)
        ->delete('/binh-luan/'.$comment->getKey())
        ->assertRedirect($friendsPost->url().'#comments');

    $this->assertSoftDeleted('comments', ['id' => $comment->getKey()]);

    // Post owner can also delete another user's comment
    $this->actingAs($friend)
        ->post('/blog/'.$friendsPost->getKey().'/binh-luan', ['content' => 'Chủ blog xóa giúp']);
    $second = Comment::query()->latest('id')->firstOrFail();

    $this->actingAs($owner)
        ->delete('/binh-luan/'.$second->getKey())
        ->assertRedirect($friendsPost->url().'#comments');
    $this->assertSoftDeleted('comments', ['id' => $second->getKey()]);
});

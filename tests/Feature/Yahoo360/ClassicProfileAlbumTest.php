<?php

use App\Modules\BlogPortal\Services\BlogPortalService;
use App\Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('public');
    $this->user = User::factory()->create(['username' => 'xua', 'theme' => 'classic']);
});

it('lưu sở thích, bỏ chọn hết thì xóa, từ chối mục lạ và quá 10 mục', function () {
    $base = ['display_name' => 'Xưa', 'theme' => 'classic', 'has_interests' => '1'];
    $all = config('yahoo360.interests');

    $this->actingAs($this->user)->put('/cai-dat', $base + ['interests' => [$all[0], $all[1]]])->assertSessionHasNoErrors();
    expect($this->user->fresh()->interests)->toBe([$all[0], $all[1]]);
    $this->actingAs($this->user)->put('/cai-dat', $base + ['interests' => ['lạ']])->assertSessionHasErrors('interests.0');
    $this->actingAs($this->user)->put('/cai-dat', $base + ['interests' => array_slice($all, 0, 11)])->assertSessionHasErrors('interests');
    $this->actingAs($this->user)->put('/cai-dat', $base)->assertSessionHasNoErrors();
    expect($this->user->fresh()->interests)->toBe([]);
});

it('tải ảnh hiển thị phụ, đổi làm ảnh chính rồi gỡ', function () {
    $base = ['display_name' => 'Xưa', 'theme' => 'classic'];
    $this->actingAs($this->user)->put('/cai-dat', $base + [
        'avatar' => UploadedFile::fake()->image('a.jpg'),
        'extra_avatars' => [1 => UploadedFile::fake()->image('b.jpg')],
    ])->assertSessionHasNoErrors();
    $first = $this->user->fresh();
    $extra = $first->extra_avatars[1];

    $this->actingAs($first)->put('/cai-dat', $base + ['main_avatar' => 1]);
    $swapped = $first->fresh();
    expect($swapped->avatar_path)->toBe($extra)->and($swapped->extra_avatars[1])->toBe($first->avatar_path);

    $this->actingAs($swapped)->put('/cai-dat', $base + ['remove_avatars' => [1 => '1']]);
    Storage::disk('public')->assertMissing($first->avatar_path);
    expect($swapped->fresh()->extra_avatars[1])->toBe('');
});

it('thêm, đổi tên và chỉ xóa album trống', function () {
    $url = '/cai-dat-blog/quan-ly-album';
    $this->actingAs($this->user)->post($url, ['name' => 'Cưới', 'category' => 'Gia đình'])->assertSessionHasNoErrors();
    $this->actingAs($this->user)->post($url, ['name' => 'Cưới'])->assertSessionHasErrors('name');
    $this->actingAs($this->user)->post('/cai-dat-blog/album', ['album' => 'Cưới', 'photos' => [UploadedFile::fake()->image('p.jpg')]]);

    $this->actingAs($this->user)->put($url, ['album' => 'Cưới', 'name' => 'Ngày vui', 'position' => 2, 'visibility' => 'private', 'category' => ''])->assertSessionHasNoErrors();
    $this->actingAs($this->user)->get($url)->assertOk()->assertSee('Ngày vui');
    $this->actingAs($this->user)->delete($url, ['album' => 'Ngày vui'])->assertSessionHasErrors('name');
    $this->assertDatabaseHas('media_assets', ['album' => 'Ngày vui']);

    $this->actingAs($this->user)->post($url, ['name' => 'Trống']);
    $this->actingAs($this->user)->delete($url, ['album' => 'Trống'])->assertSessionHasNoErrors();
    $this->assertDatabaseMissing('album_settings', ['name' => 'Trống']);

    $other = User::factory()->create();
    $this->actingAs($other)->put($url, ['album' => 'Ngày vui', 'name' => 'Cướp', 'position' => 0, 'visibility' => 'public'])->assertNotFound();
});

it('lật trang tâm trạng và có module đồng hồ ẩn sẵn', function () {
    $blog = app(BlogPortalService::class)->ensureBlogForUser($this->user);
    foreach (range(1, 15) as $i) {
        $this->actingAs($this->user)->post('/blog', ['title' => "Bài {$i}", 'content_html' => '<p>x</p>', 'visibility' => 'public', 'mood' => array_key_first(config('yahoo360.moods'))]);
    }

    $this->get('/xua')->assertOk()->assertSee('tam_trang=2', false);
    $this->get('/xua?tam_trang=2')->assertOk()->assertSee('Tâm trạng mới hơn')->assertDontSee('tam_trang=3', false);
    expect($blog->fresh()->modules->firstWhere('module_key', 'mod_clock')->is_visible)->toBeFalse();
});

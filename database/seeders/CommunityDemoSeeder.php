<?php

namespace Database\Seeders;

use App\Modules\Blast\Services\BlastServiceInterface;
use App\Modules\Blog\Models\Post;
use App\Modules\Blog\Services\PostServiceInterface;
use App\Modules\BlogPortal\Models\GuestbookEntry;
use App\Modules\BlogPortal\Services\BlogPortalService;
use App\Modules\BlogPortal\Services\MediaAssetService;
use App\Modules\Comments\Services\CommentServiceInterface;
use App\Modules\Friends\Models\Friendship;
use App\Modules\Home\Models\CommunityPick;
use App\Modules\User\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Thêm blogger hư cấu (database/seeders/demo/bloggers.php) kèm ảnh đại diện vẽ tại chỗ, bài viết, bình luận,
 * kết bạn và sổ lưu bút để trang Cộng đồng có dữ liệu. Chạy lại không nhân đôi:
 * php artisan db:seed --class=CommunityDemoSeeder
 */
class CommunityDemoSeeder extends Seeder
{
    private const COMMENTS = [
        'Đọc xong thấy muốn làm thử liền, cảm ơn bạn đã chia sẻ!',
        'Đoạn cuối dễ thương quá, mình đọc lại hai lần.',
        'Nhà mình cũng y chang, đọc mà cười.',
        'Cho mình hỏi thêm một chút trong sổ lưu bút nhé.',
        'Lưu lại để cuối tuần áp dụng.',
        'Viết hay ghê, mong bài tiếp theo.',
        'Nhớ hồi xưa quá, cảm ơn vì đã kể.',
    ];

    public function run(PostServiceInterface $posts, CommentServiceInterface $comments, BlogPortalService $portal,
        MediaAssetService $media, BlastServiceInterface $blasts): void
    {
        $people = require __DIR__.'/demo/bloggers.php';
        $users = [];
        $blogs = [];

        foreach ($people as $username => $p) {
            $users[$username] = $user = User::query()->firstOrCreate(['username' => $username], [
                'name' => $p['name'], 'display_name' => $p['display'], 'email' => "{$username}@yahoo360.local",
                'password' => 'password123', 'tagline' => $p['tagline'], 'about' => $p['about'], 'location' => $p['location'],
                'theme' => 'classic', 'blog_title' => $p['blog'], 'blog_description' => $p['tagline'],
                'default_visibility' => 'public', 'default_allow_comments' => true, 'email_verified_at' => now(),
            ]);
            $this->avatar($user, $p['avatar']);

            $blogs[$username] = $blog = $portal->ensureBlogForUser($user);
            if ($user->wasRecentlyCreated) {
                $portal->saveThemeAndCss($blog->fresh(), ['base_preset_id' => $p['theme'], 'is_plus' => true, 'apply_preset_tokens' => true]);
            }
            if ($user->blasts()->count() === 0) {
                $blasts->postBlast($user, ['content' => $p['blast'][0], 'icon' => $p['blast'][1], 'mood_type' => $p['blast'][2], 'link' => null]);
            }
        }

        // Bốn tài khoản demo cũ cũng có ảnh riêng.
        foreach ([
            'demo' => ['#f3b6c8', '#f1c8a8', '#2d1b14', '#8e5bb5', 'long', false],
            'hoa' => ['#ffd1dc', '#f3cbae', '#43261a', '#2f8f6b', 'bun', true],
            'minh' => ['#a9d4f5', '#dfae88', '#15100c', '#c0503f', 'short', false],
            'lan' => ['#b9a6e0', '#eec3a3', '#21130e', '#f0a202', 'long', true],
        ] as $username => $look) {
            if ($old = User::query()->where('username', $username)->first()) {
                $this->avatar($old, $look);
                $users[$username] = $old;
            }
        }

        $names = array_keys($users);
        $n = 0;
        foreach ($people as $username => $p) {
            $author = $users[$username];
            foreach ($p['posts'] as $i => [$title, $tags, $mood, $daysAgo, $views, $paragraphs, $scene]) {
                $n++;
                if (Post::withTrashed()->where('user_id', $author->getKey())->where('title', $title)->exists()) {
                    continue;
                }
                $html = implode('', array_map(fn (string $text) => '<p>'.e($text).'</p>', $paragraphs));
                if ($scene && ($url = $this->cover($author, $blogs[$username], $media, $scene, $title, $n))) {
                    $html = '<p><img src="'.e($url).'" alt="'.e($title).'"></p>'.$html;
                }
                $at = now()->subDays($daysAgo)->subMinutes($n * 23);
                $post = $posts->createPost($author, [
                    'title' => $title, 'content_html' => $html, 'editor_mode' => 'html', 'visibility' => Post::VISIBILITY_PUBLIC,
                    'mood' => $mood, 'tags' => $tags, 'allow_comments' => true, 'published_at' => $at,
                ]);
                $post->forceFill(['view_count' => $views])->save();

                // Bài càng nhiều lượt xem càng đông người ghé bình luận.
                $others = array_values(array_diff($names, [$username]));
                for ($c = 0; $c < min(5, intdiv($views, 35)); $c++) {
                    $commenter = $users[$others[($n * 3 + $c * 5) % count($others)]];
                    $first = $comments->addComment($post, $commenter, self::COMMENTS[($n + $c) % count(self::COMMENTS)]);
                    if ($c === 0) {
                        $comments->addComment($post, $author, 'Cảm ơn bạn ghé đọc nhé!', $first->getKey());
                    }
                }
            }
        }

        $usernames = array_keys($people);
        foreach ($usernames as $i => $username) {
            $me = $users[$username];
            foreach ([1, 3] as $step) {
                $other = $users[$usernames[($i + $step) % count($usernames)]];
                $exists = Friendship::query()
                    ->where(fn ($q) => $q->where('requester_id', $me->getKey())->where('addressee_id', $other->getKey()))
                    ->orWhere(fn ($q) => $q->where('requester_id', $other->getKey())->where('addressee_id', $me->getKey()))
                    ->exists();
                if (! $exists) {
                    Friendship::query()->create(['requester_id' => $me->getKey(), 'addressee_id' => $other->getKey(), 'status' => Friendship::STATUS_ACCEPTED]);
                }
            }
            for ($s = 1; $s <= ($i % 4) + 1; $s++) {
                $signer = $users[$usernames[($i + $s * 2 + 1) % count($usernames)]];
                if ($signer->is($me)) {
                    continue;
                }
                GuestbookEntry::query()->firstOrCreate(
                    ['blog_id' => $blogs[$username]->getKey(), 'author_id' => $signer->getKey()],
                    ['content' => 'Ghé thăm nhà bạn, để lại dấu chân. Hôm nào qua blog mình chơi nhé!', 'is_private' => false],
                );
            }
        }

        foreach (['thanhtung', 'banhmi', 'mocmien'] as $username) {
            CommunityPick::query()->firstOrCreate(['kind' => CommunityPick::FEATURED, 'user_id' => $users[$username]->getKey()]);
        }
    }

    private function cover(User $user, $blog, MediaAssetService $media, array $scene, string $caption, int $seed): ?string
    {
        if (! function_exists('imagecreatetruecolor')) {
            return null;
        }
        [$top, $bottom, $land] = $scene;
        $img = imagecreatetruecolor(640, 400);
        $rgb = fn (string $hex) => sscanf($hex, '#%02x%02x%02x');
        [$a, $b] = [$rgb($top), $rgb($bottom)];
        for ($y = 0; $y < 400; $y++) {
            $mix = array_map(fn ($from, $to) => (int) ($from + ($to - $from) * $y / 399), $a, $b);
            imageline($img, 0, $y, 639, $y, imagecolorallocate($img, ...$mix));
        }
        imagefilledellipse($img, 100 + ($seed * 71) % 440, 110, 84, 84, imagecolorallocate($img, 255, 246, 208));
        foreach ([[140, 400, 480], [500, 420, 560], [320, 470, 400]] as $k => [$x, $y, $w]) {
            imagefilledellipse($img, $x + ($seed * 29) % 90 - $k * 17, $y, $w, 220 - $k * 22, imagecolorallocate($img, ...$rgb($land)));
        }
        $tmp = tempnam(sys_get_temp_dir(), 'y360');
        imagepng($img, $tmp);
        $asset = $media->storeUploadedMedia($user, $blog, new UploadedFile($tmp, "cover-{$seed}.png", 'image/png', null, true), 'photo');
        $asset->update(['album' => 'Ảnh bài viết', 'caption' => $caption]);
        @unlink($tmp);

        return (string) parse_url($asset->url(), PHP_URL_PATH);
    }

    /** Chân dung vẽ đơn giản (không dùng ảnh người thật). Không đè ảnh người dùng đã tải lên. */
    private function avatar(User $user, array $look): void
    {
        if ($user->avatar_path || ! function_exists('imagecreatetruecolor')) {
            return;
        }
        [$background, $skin, $hair, $shirt, $style, $glasses] = $look;
        // Vẽ gấp bốn rồi thu nhỏ cho mịn nét.
        $img = imagecreatetruecolor(800, 800);
        $c = fn (string $hex) => imagecolorallocate($img, ...sscanf($hex, '#%02x%02x%02x'));
        $oval = fn (int $x, int $y, int $w, int $h, int $color) => imagefilledellipse($img, $x, $y, $w, $h, $color);
        imagefill($img, 0, 0, $c($background));
        if ($style === 'long') {
            $oval(400, 380, 460, 480, $c($hair));
            imagefilledrectangle($img, 170, 380, 630, 640, $c($hair));
        }
        if ($style === 'bun') {
            $oval(400, 130, 200, 180, $c($hair));
        }
        $oval(400, 840, 620, 460, $c($shirt));
        imagefilledrectangle($img, 345, 480, 455, 650, $c($skin));
        $oval(400, 380, 350, 400, $c($skin));
        imagefilledarc($img, 400, 330, 375, 340, 180, 360, $c($hair), IMG_ARC_PIE);
        $oval(300, 290, 170, 110, $c($hair));
        $dark = $c('#2a1c14');
        foreach ([325, 475] as $x) {
            $oval($x, 400, 34, 42, $dark);
            if ($glasses) {
                imagesetthickness($img, 12);
                imagearc($img, $x, 400, 120, 110, 0, 359, $dark);
            }
        }
        if ($glasses) {
            imageline($img, 385, 395, 415, 395, $dark);
        }
        imagesetthickness($img, 14);
        imagearc($img, 400, 465, 130, 90, 20, 160, $c('#9c3d35'));

        $small = imagecreatetruecolor(200, 200);
        imagecopyresampled($small, $img, 0, 0, 0, 0, 200, 200, 800, 800);
        ob_start();
        imagepng($small);
        $path = "y360/avatars/{$user->username}.png";
        Storage::disk('public')->put($path, (string) ob_get_clean());
        $user->forceFill(['avatar_path' => $path])->save();
    }
}

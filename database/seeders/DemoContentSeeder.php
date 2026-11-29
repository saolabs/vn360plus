<?php

namespace Database\Seeders;

use App\Modules\Blog\Models\Post;
use App\Modules\Blog\Services\PostServiceInterface;
use App\Modules\BlogPortal\Models\MediaAsset;
use App\Modules\BlogPortal\Services\BlogPortalService;
use App\Modules\BlogPortal\Services\MediaAssetService;
use App\Modules\Home\Models\CommunityPick;
use App\Modules\Comments\Services\CommentServiceInterface;
use App\Modules\User\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;

/**
 * Nội dung trang trí cho blog demo: thêm bài viết, bình luận, album ảnh và theme "Hoa anh đào".
 * Chạy lại được nhiều lần: php artisan db:seed --class=DemoContentSeeder
 */
class DemoContentSeeder extends Seeder
{
    public function run(PostServiceInterface $posts, CommentServiceInterface $comments, BlogPortalService $portal, MediaAssetService $media): void
    {
        $users = User::query()->whereIn('username', ['demo', 'hoa', 'minh', 'lan'])->get()->keyBy('username');
        if ($users->count() < 4) {
            return;
        }

        $demo = $users['demo'];
        $blog = $portal->ensureBlogForUser($demo);
        $photos = $this->seedPhotos($demo, $blog, $media);

        $folders = [];
        foreach (['Nhật ký', 'Sài Gòn', 'Âm nhạc', 'Du lịch'] as $name) {
            $folders[$name] = $blog->folders()->where('name', $name)->first() ?? $portal->createFolder($blog, $name);
        }

        // [tiêu đề, thư mục, tâm trạng, thẻ, số ngày trước, đoạn văn, chỉ số ảnh]
        $entries = [
            ['Sáng thứ Bảy, một ly sữa đá và cơn mưa bóng mây', 'Sài Gòn', 'binh-yen', 'saigon, ca-phe', 0, ['Quán cũ vẫn mở bản nhạc quen. Mình ngồi sát cửa kính, nhìn mưa xiên qua mấy tán me.', 'Chẳng làm gì cả, chỉ ngồi viết vài dòng cho có. Thế mà thấy vui.'], 0],
            ['Danh sách 10 bài hát nghe hoài không chán', 'Âm nhạc', 'vui-ve', 'am-nhac, playlist', 2, ['Diễm xưa, Hạ trắng, Nắng thủy tinh, Biển nhớ… và vài bài rock Việt hồi cấp ba.', 'Ai có bài hay thì để lại trong bình luận nhé, mình nghe thử hết!'], null],
            ['Chiều tan sở đi lạc trong hẻm sách', 'Sài Gòn', 'hao-hung', 'sach, saigon', 5, ['Nhặt được cuốn truyện in năm 1998, trang giấy ngả vàng, có cả chữ ký người chủ cũ.'], 1],
            ['Đà Lạt tháng Mười: sương, dã quỳ và áo len', 'Du lịch', 'lang-man', 'da-lat, du-lich', 9, ['Sáu giờ sáng đồi còn chìm trong sương. Hoa dã quỳ vàng rực hai bên đường đèo.', 'Chụp hết hai cuộn phim, về rửa ảnh mà hồi hộp như hồi nhỏ chờ quà.'], 2],
            ['Tag 7 điều ít ai biết về mình', 'Nhật ký', 'vui-ve', 'tag, ban-be', 13, ['1. Sợ ếch. 2. Thuộc lòng nick chat của cả lớp. 3. Từng thức tới sáng chỉ để chỉnh theme blog.', 'Giờ tag Hoa và Minh, trả bài đi nha!'], null],
            ['Mưa đêm, mất điện, thắp nến viết blog', 'Nhật ký', 'suy-tu', 'nhat-ky, mua', 18, ['Pin laptop còn 23%. Viết nhanh kẻo quên: hôm nay mình đã gọi về nhà và nói chuyện với mẹ gần một tiếng.'], null],
            ['Vũng Tàu hai ngày một đêm', 'Du lịch', 'hao-hung', 'bien, du-lich', 26, ['Bánh khọt, gió biển và một buổi hoàng hôn đỏ ối ngoài Bãi Sau.'], 3],
            ['Thư gửi chính mình của năm 2009', 'Nhật ký', 'hoai-niem', 'hoai-niem', 34, ['Này cậu bé tuổi mười bảy, cái blog hồng chói ấy sẽ là thứ cậu nhớ nhất đấy. Cứ viết đi.'], null],
            ['Học làm theme: trong suốt toàn tập!', 'Nhật ký', 'vui-ve', 'theme, css', 41, ['Bí quyết là đặt nền cho trang, rồi cho từng hộp trong suốt. Nhớ đổi màu chữ cho dễ đọc.'], 4],
            ['Hoa sữa, hay là chuyện một người bạn cũ', 'Âm nhạc', 'suy-tu', 'ban-be', 55, ['Có những người chỉ còn lại trong danh sách bạn bè, nick lúc nào cũng xám.'], null],
            ['Trung thu ở xóm nhỏ', 'Sài Gòn', 'binh-yen', 'saigon, trung-thu', 63, ['Lũ trẻ rước đèn ông sao chạy dọc hẻm, tiếng trống lân vọng tới tận khuya.'], 5],
        ];

        foreach ($entries as $i => [$title, $folder, $mood, $tags, $daysAgo, $paragraphs, $photo]) {
            if (Post::query()->where('user_id', $demo->getKey())->where('title', $title)->exists()) {
                continue;
            }
            $html = implode('', array_map(fn (string $p) => '<p>'.e($p).'</p>', $paragraphs));
            if ($photo !== null && isset($photos[$photo])) {
                $html = '<p><img src="'.e($photos[$photo]).'" alt="'.e($title).'"></p>'.$html;
            }
            $post = $posts->createPost($demo, [
                'title' => $title,
                'folder_id' => $folders[$folder]->getKey(),
                'content_html' => $html,
                'editor_mode' => 'html',
                'visibility' => Post::VISIBILITY_PUBLIC,
                'mood' => $mood,
                'tags' => $tags,
                'allow_comments' => true,
                'published_at' => now()->subDays($daysAgo)->subMinutes($i * 37),
            ]);
            $post->increment('view_count', 12 + $i * 17 % 90);

            if ($i % 2 === 0) {
                $first = $comments->addComment($post, $users['hoa'], 'Tem phát! Bài này dễ thương quá Thư ơi 🌸');
                $comments->addComment($post, $demo, 'Hihi cảm ơn nha, ghé chơi thường xuyên nhé!', $first->getKey());
            }
            if ($i % 3 === 0) {
                $comments->addComment($post, $users['minh'], 'Đọc xong muốn xách máy ảnh đi liền.');
            }
        }

        CommunityPick::query()->firstOrCreate(['kind' => CommunityPick::FEATURED, 'user_id' => $users['hoa']->getKey()]);
        foreach ([
            ['Offline blogger Sài Gòn: cà phê sáng Chủ nhật', 'Hẹn nhau 8 giờ sáng ở công viên 30/4. Nhớ mang theo sổ lưu bút giấy nhé!', '/demo/guestbook'],
            ['Cuộc thi “Góc blog dễ thương”', 'Trang trí blog bằng CSS rồi để lại địa chỉ trong sổ lưu bút của chủ nhà.', '/cai-dat-blog'],
            ['Album ảnh đã mở cửa', 'Giờ bạn có thể tải nhiều ảnh một lúc và chia theo album.', '/demo/album'],
        ] as [$title, $body, $url]) {
            CommunityPick::query()->firstOrCreate(['kind' => CommunityPick::NOTICE, 'title' => $title], ['body' => $body, 'url' => $url]);
        }

        $portal->saveThemeAndCss($blog->fresh(), [
            'base_preset_id' => 'classic',
            'is_plus' => true,
            'apply_preset_tokens' => true,
            'blog_font' => 'tahoma',
            'blog_bg_pattern' => 'none',
            'blog_cursor' => 'sparkle',
            'blog_link_color' => '#c2246f',
            'blog_bg_color' => '#ffeaf3',
            'raw_custom_css' => file_get_contents(__DIR__.'/demo/hoa-anh-dao.css'),
        ]);
    }

    /**
     * Vẽ vài ảnh phong cảnh đơn giản cho album (không dùng ảnh của bên thứ ba).
     *
     * @return list<string> URL ảnh theo thứ tự
     */
    private function seedPhotos(User $user, $blog, MediaAssetService $media): array
    {
        $shots = [
            ['Quán quen', '#f6c9a0', '#fff1d6', '#8a5a44'], ['Hẻm sách', '#b9d8f0', '#eef7ff', '#4f7d5c'],
            ['Đồi dã quỳ', '#9fd0ff', '#fff3b0', '#d99a00'], ['Hoàng hôn Bãi Sau', '#ff8f70', '#ffd59a', '#2d4f7c'],
            ['Góc bàn viết', '#e7c6ff', '#ffe3f1', '#7a4f9a'], ['Đêm rằm', '#1f2a5a', '#56649c', '#101530'],
        ];
        $existing = MediaAsset::query()->where('blog_id', $blog->getKey())->where('kind', 'photo')->orderBy('id')->get();

        if ($existing->isEmpty() && function_exists('imagecreatetruecolor')) {
            foreach ($shots as $n => [$caption, $top, $bottom, $land]) {
                $img = imagecreatetruecolor(640, 440);
                $color = fn (string $hex) => imagecolorallocate($img, ...sscanf($hex, '#%02x%02x%02x'));
                [$a, $b] = [sscanf($top, '#%02x%02x%02x'), sscanf($bottom, '#%02x%02x%02x')];
                for ($y = 0; $y < 440; $y++) {
                    $mix = array_map(fn ($from, $to) => (int) ($from + ($to - $from) * $y / 439), $a, $b);
                    imageline($img, 0, $y, 639, $y, imagecolorallocate($img, ...$mix));
                }
                imagefilledellipse($img, 120 + $n * 80, 130, 96, 96, $color('#fff6d0'));
                foreach ([[160, 430, 520], [480, 450, 600], [330, 520, 420]] as $k => [$x, $y, $w]) {
                    imagefilledellipse($img, $x + $n * 23 - $k * 11, $y, $w, 230 - $k * 20, $color($land));
                }
                $tmp = tempnam(sys_get_temp_dir(), 'y360');
                imagepng($img, $tmp);
                $media->storeUploadedMedia($user, $blog, new UploadedFile($tmp, "demo-{$n}.png", 'image/png', null, true), 'photo')
                    ->update(['album' => 'Kỷ niệm 2026', 'caption' => $caption]);
                @unlink($tmp);
            }
            $existing = MediaAsset::query()->where('blog_id', $blog->getKey())->where('kind', 'photo')->orderBy('id')->get();
        }

        return $existing->map(fn (MediaAsset $m) => (string) parse_url($m->url(), PHP_URL_PATH))->all();
    }
}

<?php

namespace Database\Seeders;

use App\Modules\Blast\Services\BlastServiceInterface;
use App\Modules\Blog\Models\Post;
use App\Modules\Blog\Services\PostServiceInterface;
use App\Modules\BlogPortal\Models\FavoriteBlog;
use App\Modules\BlogPortal\Models\GuestbookEntry;
use App\Modules\BlogPortal\Services\BlogPortalService;
use App\Modules\Comments\Services\CommentServiceInterface;
use App\Modules\Friends\Models\Friendship;
use App\Modules\Lists\Services\UserListServiceInterface;
use App\Modules\User\Models\User;
use App\Modules\Visitors\Services\VisitorServiceInterface;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'username' => 'testuser',
                'name' => 'Test User',
                'display_name' => 'Test User',
                'password' => 'password',
                'email_verified_at' => now(),
                'theme' => 'classic',
            ]
        );

        $demoBlogModules = [
            'show_blast' => true,
            'show_about' => true,
            'show_friends' => true,
            'show_visitors' => true,
            'show_lists' => true,
            'show_tags' => true,
            'show_custom_box' => true,
            'custom_box_title' => 'Góc nhỏ Sài Gòn',
            'custom_box_content' => "Chào mừng ghé thăm blog Yahoo! 360° Plus của Minh Thư.\nThích cà phê sữa đá, sách cũ và nhạc Trịnh.",
            'music_title' => 'Em Còn Nhớ Hay Em Đã Quên — Trịnh Công Sơn',
            'music_url' => 'https://open.spotify.com/track/4cOdK2wGLETKBW3PvgPWqT',
        ];

        $demo = User::query()->firstOrCreate(
            ['username' => 'demo'],
            [
                'name' => 'Minh Thư',
                'display_name' => 'Minh Thư (360°)',
                'email' => 'demo@yahoo360.local',
                'password' => 'password123',
                'tagline' => 'Cà phê sáng, nhạc Trịnh và những dòng blog cuối thu.',
                'about' => "Thích viết nhật ký đêm khuya, sưu tầm vé xem phim và nghe nhạc acoustic.\nGhé nhà chơi nhớ để lại dấu chân nhé!",
                'location' => 'TP. Hồ Chí Minh',
                'birthday' => '1992-08-18',
                'gender' => 'nu',
                'theme' => 'plus-purple',
                'is_plus' => true,
                'blog_title' => 'Góc Nhật Ký Cuối Thu',
                'blog_description' => 'Nơi lưu giữ những mảnh ký ức Sài Gòn, cà phê sáng và những trang viết tay.',
                'blog_signature' => '— Viết từ góc quán quen, Sài Gòn một chiều mưa —',
                'blog_layout' => 'three-column',
                'blog_font' => 'tahoma',
                'blog_bg_pattern' => 'none',
                'posts_per_page' => 10,
                'default_visibility' => 'public',
                'default_allow_comments' => true,
                'blog_modules' => $demoBlogModules,
                'email_verified_at' => now(),
            ]
        );
        $demo->forceFill([
            'is_plus' => true,
            'theme' => 'classic',
            'blog_title' => 'Góc Nhật Ký Cuối Thu',
            'blog_description' => 'Nơi lưu giữ những mảnh ký ức Sài Gòn, cà phê sáng và những trang viết tay.',
            'blog_signature' => '— Viết từ góc quán quen, Sài Gòn một chiều mưa —',
            'blog_layout' => 'three-column',
            'blog_font' => 'tahoma',
            'blog_bg_pattern' => 'none',
            'posts_per_page' => 10,
            'default_visibility' => 'public',
            'default_allow_comments' => true,
            'blog_modules' => $demoBlogModules,
        ])->save();

        $hoa = User::query()->firstOrCreate(
            ['username' => 'hoa'],
            [
                'name' => 'Ngọc Hoa',
                'display_name' => 'Ngọc Hoa 🌸',
                'email' => 'hoa@yahoo360.local',
                'password' => 'password123',
                'tagline' => 'Mỗi ngày một trang sách hay.',
                'about' => 'Yêu hoa cúc họa mi và trà hoa nhài.',
                'location' => 'Hà Nội',
                'gender' => 'nu',
                'theme' => 'hong',
                'email_verified_at' => now(),
            ]
        );

        $minh = User::query()->firstOrCreate(
            ['username' => 'minh'],
            [
                'name' => 'Hoàng Minh',
                'display_name' => 'Hoàng Minh',
                'email' => 'minh@yahoo360.local',
                'password' => 'password123',
                'tagline' => 'Lập trình, nhiếp ảnh và những chuyến đi.',
                'about' => 'Đam mê máy ảnh phim và công nghệ web.',
                'location' => 'Đà Nẵng',
                'gender' => 'nam',
                'theme' => 'xanh-la',
                'email_verified_at' => now(),
            ]
        );

        $lan = User::query()->firstOrCreate(
            ['username' => 'lan'],
            [
                'name' => 'Phương Lan',
                'display_name' => 'Phương Lan',
                'email' => 'lan@yahoo360.local',
                'password' => 'password123',
                'tagline' => 'Đêm nghe mưa rơi trên mái tôn.',
                'about' => 'Viết linh tinh cho đỡ nhớ.',
                'location' => 'Cần Thơ',
                'gender' => 'nu',
                'theme' => 'dem',
                'email_verified_at' => now(),
            ]
        );

        /** @var BlogPortalService $portal */
        $portal = app(BlogPortalService::class);
        $demoBlog = $portal->ensureBlogForUser($demo);
        $hoaBlog = $portal->ensureBlogForUser($hoa);
        $minhBlog = $portal->ensureBlogForUser($minh);
        $portal->ensureBlogForUser($lan);

        // Áp dụng Design Tokens + Custom CSS sạch mẫu cho demo blog
        $portal->saveThemeAndCss($demoBlog, [
            'base_preset_id' => 'classic',
            'is_plus' => true,
            'apply_preset_tokens' => true,
            'blog_font' => 'tahoma',
            'blog_bg_pattern' => 'none',
            'blog_cursor' => 'sparkle',
            'module_backdrop_blur' => 0,
            'raw_custom_css' => "body.blog_my .ycntmod {\n  border-radius: 3px;\n}\n#yblogtitle .mbd {\n  letter-spacing: 0.2px;\n}\n",
        ]);

        if ($demoBlog->folders()->count() === 0) {
            $fJournal = $portal->createFolder($demoBlog, 'Nhật ký', 'Những trang viết thường ngày');
            $fSaigon = $portal->createFolder($demoBlog, 'Sài Gòn', 'Cà phê, góc phố và mưa chiều');
            $portal->createFolder($demoBlog, 'Âm nhạc', 'Khúc Trịnh Công Sơn & acoustic');
        } else {
            $fJournal = $demoBlog->folders()->where('slug', 'nhat-ky')->first();
            $fSaigon = $demoBlog->folders()->where('slug', 'sai-gon')->first();
        }

        Friendship::query()->firstOrCreate(
            ['requester_id' => $demo->getKey(), 'addressee_id' => $hoa->getKey()],
            ['status' => Friendship::STATUS_ACCEPTED]
        );
        Friendship::query()->firstOrCreate(
            ['requester_id' => $demo->getKey(), 'addressee_id' => $minh->getKey()],
            ['status' => Friendship::STATUS_ACCEPTED]
        );
        Friendship::query()->firstOrCreate(
            ['requester_id' => $lan->getKey(), 'addressee_id' => $demo->getKey()],
            ['status' => Friendship::STATUS_PENDING]
        );

        $blastService = app(BlastServiceInterface::class);
        if ($demo->blasts()->count() === 0) {
            $blastService->postBlast($demo, [
                'content' => 'Chào buổi sáng cả nhà 360°! Hôm nay trời Sài Gòn mát dịu quá ☕',
                'icon' => 'coffee',
                'mood_type' => 'thought',
                'link' => null,
            ]);
        }
        if ($hoa->blasts()->count() === 0) {
            $blastService->postBlast($hoa, [
                'content' => 'Vừa đọc xong chương cuối Rừng Na Uy, thấy lòng nhẹ bẫng.',
                'icon' => 'love',
                'mood_type' => 'quote',
                'link' => null,
            ]);
        }
        if ($minh->blasts()->count() === 0) {
            $blastService->postBlast($minh, [
                'content' => 'Đang nghe lại playlist rock Việt 2006 🎵',
                'icon' => 'music',
                'mood_type' => 'yell',
                'link' => null,
            ]);
        }
        if ($lan->blasts()->count() === 0) {
            $blastService->postBlast($lan, [
                'content' => 'Khuya rồi mà vẫn chưa ngủ được...',
                'icon' => 'sleepy',
                'mood_type' => 'whisper',
                'link' => null,
            ]);
        }

        $postService = app(PostServiceInterface::class);
        $commentService = app(CommentServiceInterface::class);

        if ($demo->posts()->count() === 0) {
            $p1 = $postService->createPost($demo, [
                'title' => 'Ký ức những tối ngồi quán net viết Yahoo 360° Plus',
                'folder_id' => $fJournal?->getKey(),
                'is_highlighted' => true,
                'content_blocks' => [
                    'version' => 1,
                    'blocks' => [
                        ['type' => 'heading', 'data' => ['level' => 2, 'text' => 'Ngày ấy và những dòng Blast']],
                        ['type' => 'paragraph', 'data' => ['text' => 'Tan học là ghé quán quen, mở Yahoo! Messenger rồi sang Yahoo! 360° Plus sắp xếp lại các hộp module 3 cột và chỉnh CSS trong suốt.']],
                        ['type' => 'quote', 'data' => ['text' => 'Mỗi dòng Blast là một tâm trạng nhỏ xíu mà cả lớp đều đọc được.', 'caption' => 'Nhật ký 2009']],
                        ['type' => 'list', 'data' => ['style' => 'unordered', 'items' => ['Theme tím cổ điển 360 Plus', 'Sổ lưu bút ký tên cuối tuần', 'Bài nhạc acoustic tự chọn']]],
                        ['type' => 'divider', 'data' => []],
                        ['type' => 'paragraph', 'data' => ['text' => 'Giờ viết lại trên nền tảng hiện đại, an toàn nhưng vẫn giữ trọn cảm giác thân quen.']],
                    ],
                ],
                'content_html' => '<p>Ngày ấy ngồi quán net viết Yahoo 360° Plus.</p>',
                'visibility' => Post::VISIBILITY_PUBLIC,
                'mood' => 'hoai-niem',
                'tags' => 'hoai-niem, nhat-ky, saigon',
                'allow_comments' => true,
            ]);
            $commentService->addComment($p1, $hoa, 'Đọc mà nhớ hồi cấp 3 quá Thư ơi! Hồi đó đứa nào cũng thi nhau trang trí blog.');
            $commentService->addComment($p1, $minh, 'Theme tím huyền thoại đây rồi!');

            $postService->createPost($demo, [
                'title' => 'Cuối tuần tụ tập cà phê bệt (Chỉ bạn bè)',
                'folder_id' => $fSaigon?->getKey(),
                'content_html' => '<p>Chủ nhật này 9h sáng ở công viên 30/4 nhé hội bạn thân ơi! Ai đi được nhắn mình biết.</p>',
                'visibility' => Post::VISIBILITY_FRIENDS,
                'mood' => 'vui-ve',
                'tags' => 'ban-be, ca-phe',
                'allow_comments' => true,
            ]);

            $postService->createPost($demo, [
                'title' => 'Những điều chỉ giữ cho riêng mình',
                'folder_id' => $fJournal?->getKey(),
                'content_html' => '<p>Ghi chú cá nhân cho mục tiêu năm mới và những dự định còn ấp ủ.</p>',
                'visibility' => Post::VISIBILITY_PRIVATE,
                'mood' => 'suy-tu',
                'tags' => 'rieng-tu',
                'allow_comments' => false,
            ]);
        }

        if ($hoa->posts()->count() === 0) {
            $postService->createPost($hoa, [
                'title' => 'Hà Nội mùa thu hoa sữa',
                'content_html' => '<p>Chiều đi dạo quanh hồ Tây, gió heo may se lạnh làm nhớ những trang nhật ký cũ.</p>',
                'visibility' => Post::VISIBILITY_PUBLIC,
                'mood' => 'binh-yen',
                'tags' => 'ha-noi, mua-thu',
                'allow_comments' => true,
            ]);
        }

        if ($minh->posts()->count() === 0) {
            $postService->createPost($minh, [
                'title' => 'Bộ ảnh phim đầu tiên tại Đà Nẵng',
                'content_html' => '<p>Màu film Kodak Gold 200 lên nắng biển thật dịu mắt.</p>',
                'visibility' => Post::VISIBILITY_PUBLIC,
                'mood' => 'hao-hung',
                'tags' => 'nhiep-anh, da-nang',
                'allow_comments' => true,
            ]);
        }

        if ($demoBlog->guestbookEntries()->count() === 0) {
            GuestbookEntry::query()->create([
                'blog_id' => $demoBlog->getKey(),
                'author_id' => $hoa->getKey(),
                'content' => 'Ghé thăm nhà mới 360° Plus của Thư! Bố cục 3 cột nhìn rất hoài niệm nhé.',
                'is_private' => false,
            ]);
            GuestbookEntry::query()->create([
                'blog_id' => $demoBlog->getKey(),
                'author_id' => $minh->getKey(),
                'content' => 'Ký lưu bút phát nào — hôm nào rảnh chia sẻ thêm bộ theme nhé!',
                'is_private' => false,
            ]);
        }

        FavoriteBlog::query()->firstOrCreate(['blog_id' => $demoBlog->getKey(), 'target_blog_id' => $hoaBlog->getKey()], ['note' => 'Nhật ký Hà Nội']);
        FavoriteBlog::query()->firstOrCreate(['blog_id' => $demoBlog->getKey(), 'target_blog_id' => $minhBlog->getKey()], ['note' => 'Ảnh phim Đà Nẵng']);

        $visitorService = app(VisitorServiceInterface::class);
        $visitorService->record($hoa, $demo);
        $visitorService->record($minh, $demo);

        $listService = app(UserListServiceInterface::class);
        $listService->saveUserLists($demo, [
            'books' => ['title' => 'Sách gối đầu giường', 'items_text' => "Tôi thấy hoa vàng trên cỏ xanh\nRừng Na Uy\nHoàng tử bé"],
            'movies' => ['title' => 'Phim xem đi xem lại', 'items_text' => "In the Mood for Love\nSpirited Away\nMắt biếc"],
            'music' => ['title' => 'Nhạc hay nghe khuya', 'items_text' => "Nhạc Trịnh Công Sơn\nNgọt Band\nHà Anh Tuấn"],
        ]);

        $this->call(DemoContentSeeder::class);
        $this->call(CommunityDemoSeeder::class);
    }
}

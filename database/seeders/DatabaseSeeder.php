<?php

namespace Database\Seeders;

use App\Modules\Blast\Services\BlastServiceInterface;
use App\Modules\Blog\Models\Post;
use App\Modules\Blog\Services\PostServiceInterface;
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
            'custom_box_content' => "Chào mừng ghé thăm blog Yahoo! 360° của Minh Thư.\nThích cà phê sữa đá, sách cũ và nhạc Trịnh.",
            'music_title' => 'Em Còn Nhớ Hay Em Đã Quên — Trịnh Công Sơn',
            'music_url' => 'https://example.com/music/em-con-nho-hay-em-da-quen',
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
                'theme' => 'classic',
                'is_plus' => true,
                'blog_title' => 'Góc Nhật Ký Cuối Thu',
                'blog_description' => 'Nơi lưu giữ những mảnh ký ức Sài Gòn, cà phê sáng và những trang viết tay.',
                'blog_signature' => '— Viết từ góc quán quen, Sài Gòn một chiều mưa —',
                'blog_layout' => 'three-column',
                'blog_font' => 'georgia',
                'blog_bg_pattern' => 'paper',
                'posts_per_page' => 10,
                'default_visibility' => 'public',
                'default_allow_comments' => true,
                'blog_modules' => $demoBlogModules,
                'email_verified_at' => now(),
            ]
        );
        $demo->forceFill([
            'is_plus' => true,
            'blog_title' => 'Góc Nhật Ký Cuối Thu',
            'blog_description' => 'Nơi lưu giữ những mảnh ký ức Sài Gòn, cà phê sáng và những trang viết tay.',
            'blog_signature' => '— Viết từ góc quán quen, Sài Gòn một chiều mưa —',
            'blog_layout' => 'three-column',
            'blog_font' => 'georgia',
            'blog_bg_pattern' => 'paper',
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
                'link' => null,
            ]);
        }
        if ($hoa->blasts()->count() === 0) {
            $blastService->postBlast($hoa, [
                'content' => 'Vừa đọc xong chương cuối Rừng Na Uy, thấy lòng nhẹ bẫng.',
                'icon' => 'love',
                'link' => null,
            ]);
        }
        if ($minh->blasts()->count() === 0) {
            $blastService->postBlast($minh, [
                'content' => 'Đang nghe lại playlist rock Việt 2006 🎵',
                'icon' => 'music',
                'link' => null,
            ]);
        }
        if ($lan->blasts()->count() === 0) {
            $blastService->postBlast($lan, [
                'content' => 'Khuya rồi mà vẫn chưa ngủ được...',
                'icon' => 'sleepy',
                'link' => null,
            ]);
        }

        $postService = app(PostServiceInterface::class);
        $commentService = app(CommentServiceInterface::class);

        if ($demo->posts()->count() === 0) {
            $p1 = $postService->createPost($demo, [
                'title' => 'Ký ức những tối ngồi quán net viết Yahoo 360°',
                'content_html' => '<p>Ngày ấy cứ tan học là ghé quán quen, mở <b>Yahoo! Messenger</b> rồi sang <i>Yahoo! 360°</i> chỉnh lại cái theme tím biếc.</p><blockquote>Mỗi dòng Blast là một tâm trạng nhỏ xíu mà cả lớp đều đọc được.</blockquote><p>Giờ nhìn lại vẫn thấy ấm áp lạ kỳ.</p>',
                'visibility' => Post::VISIBILITY_PUBLIC,
                'mood' => 'hoai-niem',
                'tags' => 'hoai-niem, nhat-ky, saigon',
                'allow_comments' => true,
            ]);
            $commentService->addComment($p1, $hoa, 'Đọc mà nhớ hồi cấp 3 quá Thư ơi! Hồi đó đứa nào cũng thi nhau trang trí blog.');
            $commentService->addComment($p1, $minh, 'Theme tím huyền thoại đây rồi!');

            $postService->createPost($demo, [
                'title' => 'Cuối tuần tụ tập cà phê bệt (Chỉ bạn bè)',
                'content_html' => '<p>Chủ nhật này 9h sáng ở công viên 30/4 nhé hội bạn thân ơi! Ai đi được nhắn mình biết.</p>',
                'visibility' => Post::VISIBILITY_FRIENDS,
                'mood' => 'vui-ve',
                'tags' => 'ban-be, ca-phe',
                'allow_comments' => true,
            ]);

            $postService->createPost($demo, [
                'title' => 'Những điều chỉ giữ cho riêng mình',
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

        $visitorService = app(VisitorServiceInterface::class);
        $visitorService->record($hoa, $demo);
        $visitorService->record($minh, $demo);

        $listService = app(UserListServiceInterface::class);
        $listService->saveUserLists($demo, [
            'books' => ['title' => 'Sách gối đầu giường', 'items_text' => "Tôi thấy hoa vàng trên cỏ xanh\nRừng Na Uy\nHoàng tử bé"],
            'movies' => ['title' => 'Phim xem đi xem lại', 'items_text' => "In the Mood for Love\nSpirited Away\nMắt biếc"],
            'music' => ['title' => 'Nhạc hay nghe khuya', 'items_text' => "Nhạc Trịnh Công Sơn\nNgọt Band\nHà Anh Tuấn"],
        ]);
    }
}

<?php

// Nhãn khu quản trị của dự án. Sửa xong chạy: php artisan admin:lang:sync
return ['admin' => [
    'embed_code' => ['title' => 'Mã nhúng', 'head' => 'Trong thẻ <head>', 'top' => 'Đầu trang (sau <body>)', 'bottom' => 'Cuối trang (trước </body>)', 'placeholder' => 'Dán mã theo dõi, widget… Mã chạy nguyên văn trên trang web.'],
    'posts' => ['title' => 'Bài viết', 'name' => 'Tiêu đề', 'author' => 'Tác giả', 'visibility' => 'Phạm vi', 'published' => 'Ngày đăng', 'views' => 'Lượt xem'],
    'comments' => ['title' => 'Bình luận', 'content' => 'Nội dung', 'author' => 'Người viết', 'post' => 'Bài viết', 'created' => 'Ngày viết'],
    'reports' => ['title' => 'Báo cáo blog', 'blog' => 'Blog', 'reporter' => 'Người báo cáo', 'reason' => 'Lý do', 'details' => 'Chi tiết', 'status' => 'Trạng thái',
        'open' => 'Chờ xử lý', 'resolved' => 'Đã xử lý', 'dismissed' => 'Bỏ qua'],
    'community' => ['title' => 'Trang Cộng đồng', 'kind' => 'Loại', 'featured' => 'Blogger nổi bật', 'notice' => 'Thông báo', 'user' => 'Blogger', 'name' => 'Tiêu đề', 'body' => 'Nội dung', 'url' => 'Liên kết'],
]];

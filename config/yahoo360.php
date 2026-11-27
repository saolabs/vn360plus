<?php

return [
    'reserved_usernames' => [
        'admin', 'api', 'app', 'auth', 'ban-be', 'binh-luan', 'blast', 'blog',
        'cai-dat', 'cai-dat-blog', 'dang-ky', 'dang-nhap', 'dang-xuat', 'docs', 'feed', 'friends',
        'home', 'login', 'logout', 'profile', 'register', 'rss', 'settings',
        'static', 'storage', 'system', 'u', 'up', 'user', 'users', 'viet-bai',
    ],

    'themes' => [
        'classic' => ['label' => 'Cổ điển (Yahoo! 360°)', 'plus' => false],
        'hong' => ['label' => 'Hồng Pastel', 'plus' => false],
        'xanh-la' => ['label' => 'Xanh Lá Mùa Hạ', 'plus' => false],
        'dem' => ['label' => 'Đêm Huyền Bí', 'plus' => false],
        'hoang-hon' => ['label' => 'Hoàng Hôn Sài Gòn (Plus)', 'plus' => true],
        'bien' => ['label' => 'Biển Xanh Nha Trang (Plus)', 'plus' => true],
    ],

    'blog_layouts' => [
        'left-sidebar' => '2 cột — Thanh bên trái (Yahoo! 360° cổ điển)',
        'right-sidebar' => '2 cột — Thanh bên phải',
        'three-column' => '3 cột — Phong cách Yahoo! 360° Plus',
    ],

    'blog_fonts' => [
        'tahoma' => 'Tahoma / Verdana (Cổ điển 2006)',
        'georgia' => 'Georgia / Serif (Nhật ký văn chương)',
        'courier' => 'Courier New (Máy đánh chữ)',
        'system' => 'Sans-serif hiện đại',
    ],

    'blog_bg_patterns' => [
        'none' => 'Màu nền thuần',
        'dots' => 'Chấm bi nhỏ (Polka Dots)',
        'grid' => 'Ô ly vở học trò (Grid)',
        'stars' => 'Bầu trời sao (Starry)',
        'paper' => 'Giấy viết thư cổ điển',
    ],

    'posts_per_page_options' => [5, 10, 15, 20],

    'emoticons' => [
        'smile' => ['label' => 'Vui vẻ', 'symbol' => '😊'],
        'happy' => ['label' => 'Cười lớn', 'symbol' => '😄'],
        'love' => ['label' => 'Đang yêu', 'symbol' => '😍'],
        'cool' => ['label' => 'Ngầu', 'symbol' => '😎'],
        'music' => ['label' => 'Nghe nhạc', 'symbol' => '🎵'],
        'coffee' => ['label' => 'Cà phê', 'symbol' => '☕'],
        'sad' => ['label' => 'Tâm trạng', 'symbol' => '😔'],
        'sleepy' => ['label' => 'Buồn ngủ', 'symbol' => '😴'],
        'star' => ['label' => 'Tỏa sáng', 'symbol' => '🌟'],
        'fire' => ['label' => 'Nhiệt huyết', 'symbol' => '🔥'],
    ],

    'moods' => [
        'vui-ve' => 'Vui vẻ 😊',
        'hoai-niem' => 'Hoài niệm 🕰️',
        'lang-man' => 'Lãng mạn 🌸',
        'suy-tu' => 'Suy tư 💭',
        'hao-hung' => 'Hào hứng 🎉',
        'met-moi' => 'Mệt mỏi 😮‍💨',
        'binh-yen' => 'Bình yên 🍃',
    ],

    'list_types' => [
        'books' => 'Sách yêu thích',
        'movies' => 'Phim yêu thích',
        'music' => 'Âm nhạc yêu thích',
        'other' => 'Sở thích khác',
    ],
];

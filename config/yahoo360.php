<?php

return [
    // Blog nằm ngay gốc (/ten-blog) nên mọi đường dẫn hệ thống phải có tên ở đây
    // (tests/Feature/Yahoo360/RootUrlTest.php kiểm tra điều này theo danh sách route).
    'reserved_usernames' => [
        'cong-dong', 'tai-ve', 'gioi-thieu', 'install.sh', 'install.ps1', 'thong-bao', 'blast-tra-loi', 'anh-binh-luan', 'nhom', 'nhom-chu-de', 'nhom-tra-loi', 'danh-gia', 'loi-gioi-thieu', 'dieu-khoan', 'chinh-sach-bao-mat', 'quen-mat-khau', 'dat-lai-mat-khau', 'broadcasting', 'kho-giao-dien', 'huong-dan-css', '_saola', 'sanctum', 'saola', 'sw.js', 'manifest.webmanifest', 'favicon.ico', 'favicon.svg', 'apple-touch-icon.png', 'robots.txt',
        'sitemap.xml', 'index.php', 'landing.html', 'brand-preview.html', 'reload-dev.js', 'hot', 'build', 'vendor', 'docs',
        'admin', 'api', 'app', 'auth', 'ban-be', 'bao-cao', 'binh-luan', 'blast', 'blog',
        'cai-dat', 'cai-dat-blog', 'dang-ky', 'dang-ky-google', 'dang-nhap', 'dang-xuat', 'docs', 'feed', 'friends',
        'guestbook', 'home', 'login', 'logout', 'media', 'profile', 'register', 'rss', 'settings',
        'static', 'storage', 'system', 'theme.css', 'u', 'up', 'user', 'users', 'tin-nhan', 'viet-bai', 'yeu-thich',
    ],

    'themes' => [
        'classic' => [
            'label' => 'Mặc định (Yahoo! 360° Plus)',
            'plus' => false,
            'tokens' => [
                'blog_bg_color' => '#ffffff',
                'module_surface_bg' => '#ffffff',
                'module_backdrop_blur' => '0px',
                'module_title_color' => '#ffffff',
                'module_title_text_color' => '#666666',
                'blog_text_color' => '#555555',
                'blog_link_color' => '#0000bb',
                'blog_border_color' => '#cccccc',
            ],
        ],
        'plus-purple' => [
            'label' => 'Yahoo! 360° Plus Tím Cổ Điển',
            'plus' => false,
            'tokens' => [
                'blog_bg_color' => '#f5effa',
                'module_surface_bg' => 'rgba(255, 255, 255, 0.96)',
                'module_backdrop_blur' => '2px',
                'module_title_color' => '#ede4f7',
                'module_title_text_color' => '#5b21b6',
                'blog_text_color' => '#1f2937',
                'blog_link_color' => '#6d28d9',
                'blog_border_color' => '#d6c6eb',
            ],
        ],
        'hong' => [
            'label' => 'Hồng Pastel',
            'plus' => false,
            'tokens' => [
                'blog_bg_color' => '#fdf2f6',
                'module_surface_bg' => 'rgba(255, 255, 255, 0.95)',
                'module_backdrop_blur' => '4px',
                'module_title_color' => '#fce7f3',
                'module_title_text_color' => '#9d174d',
                'blog_text_color' => '#3f1d2b',
                'blog_link_color' => '#be185d',
                'blog_border_color' => '#f4c7d8',
            ],
        ],
        'xanh-la' => [
            'label' => 'Xanh Lá Mùa Hạ',
            'plus' => false,
            'tokens' => [
                'blog_bg_color' => '#eef8f0',
                'module_surface_bg' => 'rgba(255, 255, 255, 0.95)',
                'module_backdrop_blur' => '2px',
                'module_title_color' => '#dcfce7',
                'module_title_text_color' => '#166534',
                'blog_text_color' => '#1a2e22',
                'blog_link_color' => '#15803d',
                'blog_border_color' => '#b7e4c7',
            ],
        ],
        'dem' => [
            'label' => 'Đêm Huyền Bí',
            'plus' => false,
            'tokens' => [
                'blog_bg_color' => '#0f172a',
                'module_surface_bg' => 'rgba(30, 41, 59, 0.92)',
                'module_backdrop_blur' => '6px',
                'module_title_color' => '#334155',
                'module_title_text_color' => '#f8fafc',
                'blog_text_color' => '#e2e8f0',
                'blog_link_color' => '#7dd3fc',
                'blog_border_color' => '#475569',
            ],
        ],
        'hoang-hon' => [
            'label' => 'Hoàng Hôn Sài Gòn (Plus)',
            'plus' => true,
            'tokens' => [
                'blog_bg_color' => '#fff4ea',
                'module_surface_bg' => 'rgba(255, 250, 245, 0.90)',
                'module_backdrop_blur' => '8px',
                'module_title_color' => '#ffedd5',
                'module_title_text_color' => '#9a3412',
                'blog_text_color' => '#431407',
                'blog_link_color' => '#c2410c',
                'blog_border_color' => '#fed7aa',
            ],
        ],
        'bien' => [
            'label' => 'Biển Xanh Nha Trang (Plus)',
            'plus' => true,
            'tokens' => [
                'blog_bg_color' => '#e6f6fc',
                'module_surface_bg' => 'rgba(255, 255, 255, 0.90)',
                'module_backdrop_blur' => '8px',
                'module_title_color' => '#cffafe',
                'module_title_text_color' => '#0e7490',
                'blog_text_color' => '#083344',
                'blog_link_color' => '#0284c7',
                'blog_border_color' => '#a5f3fc',
            ],
        ],
        'mua-sai-gon' => [
            'label' => 'Mưa Chiều Sài Gòn',
            'plus' => false,
            'tokens' => [
                'blog_bg_color' => '#e5ebf2',
                'module_surface_bg' => 'rgba(255, 255, 255, 0.88)',
                'module_backdrop_blur' => '6px',
                'module_title_color' => '#cbd5e1',
                'module_title_text_color' => '#1e293b',
                'blog_text_color' => '#1e293b',
                'blog_link_color' => '#334155',
                'blog_border_color' => '#94a3b8',
            ],
        ],
        'ha-noi-thu' => [
            'label' => 'Hà Nội Mùa Thu Hoa Sữa',
            'plus' => false,
            'tokens' => [
                'blog_bg_color' => '#faf3e3',
                'module_surface_bg' => 'rgba(255, 252, 245, 0.94)',
                'module_backdrop_blur' => '2px',
                'module_title_color' => '#f5e1b9',
                'module_title_text_color' => '#78350f',
                'blog_text_color' => '#451a03',
                'blog_link_color' => '#b45309',
                'blog_border_color' => '#e5c88c',
            ],
        ],
        'ca-phe-sua' => [
            'label' => 'Cà Phê Sữa Đá',
            'plus' => false,
            'tokens' => [
                'blog_bg_color' => '#f3ece4',
                'module_surface_bg' => 'rgba(255, 251, 247, 0.95)',
                'module_backdrop_blur' => '2px',
                'module_title_color' => '#dfd0be',
                'module_title_text_color' => '#4a2c18',
                'blog_text_color' => '#3e2723',
                'blog_link_color' => '#795548',
                'blog_border_color' => '#ccb6a1',
            ],
        ],
        'hoa-anh-dao' => [
            'label' => 'Hoa Anh Đào Sakura',
            'plus' => false,
            'tokens' => [
                'blog_bg_color' => '#fff0f5',
                'module_surface_bg' => 'rgba(255, 255, 255, 0.90)',
                'module_backdrop_blur' => '6px',
                'module_title_color' => '#ffe4ec',
                'module_title_text_color' => '#881337',
                'blog_text_color' => '#4c0519',
                'blog_link_color' => '#db2777',
                'blog_border_color' => '#fbcfe8',
            ],
        ],
        'bau-troi-sao' => [
            'label' => 'Bầu Trời Đầy Sao',
            'plus' => false,
            'tokens' => [
                'blog_bg_color' => '#111827',
                'module_surface_bg' => 'rgba(17, 24, 39, 0.86)',
                'module_backdrop_blur' => '8px',
                'module_title_color' => '#1e293b',
                'module_title_text_color' => '#fde68a',
                'blog_text_color' => '#f3f4f6',
                'blog_link_color' => '#93c5fd',
                'blog_border_color' => '#374151',
            ],
        ],
        'giay-viet-thu' => [
            'label' => 'Giấy Viết Thư Tay',
            'plus' => false,
            'tokens' => [
                'blog_bg_color' => '#fdf8ec',
                'module_surface_bg' => 'rgba(255, 253, 247, 0.96)',
                'module_backdrop_blur' => '0px',
                'module_title_color' => '#f3ead1',
                'module_title_text_color' => '#5c4b28',
                'blog_text_color' => '#2f2718',
                'blog_link_color' => '#8b5e34',
                'blog_border_color' => '#dfd0ae',
            ],
        ],
        'trong-suot-glass' => [
            'label' => 'Trong Suốt Toàn Tập (Glass)',
            'plus' => false,
            'tokens' => [
                'blog_bg_color' => '#dbeafe',
                'module_surface_bg' => 'rgba(255, 255, 255, 0.72)',
                'module_backdrop_blur' => '10px',
                'module_title_color' => 'rgba(224, 231, 255, 0.85)',
                'module_title_text_color' => '#1e3a8a',
                'blog_text_color' => '#0f172a',
                'blog_link_color' => '#2563eb',
                'blog_border_color' => 'rgba(147, 197, 253, 0.8)',
            ],
        ],
        'o-ly-hoc-tro' => [
            'label' => 'Vở Ô Ly Thời Áo Trắng',
            'plus' => false,
            'tokens' => [
                'blog_bg_color' => '#f8fafc',
                'module_surface_bg' => 'rgba(255, 255, 255, 0.96)',
                'module_backdrop_blur' => '0px',
                'module_title_color' => '#e0f2fe',
                'module_title_text_color' => '#0369a1',
                'blog_text_color' => '#1e293b',
                'blog_link_color' => '#0284c7',
                'blog_border_color' => '#bae6fd',
            ],
        ],
        'co-trang-thuy-mac' => [
            'label' => 'Thủy Mặc Nhã Đạm',
            'plus' => false,
            'tokens' => [
                'blog_bg_color' => '#efeee9',
                'module_surface_bg' => 'rgba(250, 249, 245, 0.94)',
                'module_backdrop_blur' => '2px',
                'module_title_color' => '#dad8cf',
                'module_title_text_color' => '#27272a',
                'blog_text_color' => '#18181b',
                'blog_link_color' => '#52525b',
                'blog_border_color' => '#c7c4ba',
            ],
        ],
        'anime-pastel' => [
            'label' => 'Kẹo Ngọt Pastel',
            'plus' => false,
            'tokens' => [
                'blog_bg_color' => '#f5f3ff',
                'module_surface_bg' => 'rgba(255, 255, 255, 0.93)',
                'module_backdrop_blur' => '6px',
                'module_title_color' => '#e0e7ff',
                'module_title_text_color' => '#4338ca',
                'blog_text_color' => '#312e81',
                'blog_link_color' => '#ec4899',
                'blog_border_color' => '#c7d2fe',
            ],
        ],
        'neon-cyber' => [
            'label' => 'Audition Neon Night',
            'plus' => false,
            'tokens' => [
                'blog_bg_color' => '#160d26',
                'module_surface_bg' => 'rgba(30, 18, 52, 0.90)',
                'module_backdrop_blur' => '8px',
                'module_title_color' => '#3b0764',
                'module_title_text_color' => '#f0abfc',
                'blog_text_color' => '#f5f3ff',
                'blog_link_color' => '#22d3ee',
                'blog_border_color' => '#7e22ce',
            ],
        ],
        'rung-thong-da-lat' => [
            'label' => 'Rừng Thông Đà Lạt',
            'plus' => false,
            'tokens' => [
                'blog_bg_color' => '#e7f1ec',
                'module_surface_bg' => 'rgba(255, 255, 255, 0.94)',
                'module_backdrop_blur' => '4px',
                'module_title_color' => '#cfe3d7',
                'module_title_text_color' => '#14532d',
                'blog_text_color' => '#14532d',
                'blog_link_color' => '#0f766e',
                'blog_border_color' => '#9ec7b1',
            ],
        ],
        'hoa-huong-duong' => [
            'label' => 'Nắng Vàng Hướng Dương',
            'plus' => false,
            'tokens' => [
                'blog_bg_color' => '#fefce8',
                'module_surface_bg' => 'rgba(255, 255, 255, 0.95)',
                'module_backdrop_blur' => '2px',
                'module_title_color' => '#fef08a',
                'module_title_text_color' => '#854d0e',
                'blog_text_color' => '#422006',
                'blog_link_color' => '#ca8a04',
                'blog_border_color' => '#fde047',
            ],
        ],
        'minimal-trang' => [
            'label' => 'Tối Giản Hiện Đại (2026)',
            'plus' => false,
            'tokens' => [
                'blog_bg_color' => '#f4f4f5',
                'module_surface_bg' => 'rgba(255, 255, 255, 0.98)',
                'module_backdrop_blur' => '0px',
                'module_title_color' => '#f4f4f5',
                'module_title_text_color' => '#18181b',
                'blog_text_color' => '#18181b',
                'blog_link_color' => '#2563eb',
                'blog_border_color' => '#e4e4e7',
            ],
        ],
        'tra-sua-matcha' => [
            'label' => 'Trà Sữa Matcha',
            'plus' => false,
            'tokens' => [
                'blog_bg_color' => '#eff6ec',
                'module_surface_bg' => 'rgba(255, 255, 255, 0.95)',
                'module_backdrop_blur' => '4px',
                'module_title_color' => '#d9ead3',
                'module_title_text_color' => '#38761d',
                'blog_text_color' => '#274e13',
                'blog_link_color' => '#4d7c0f',
                'blog_border_color' => '#b6d7a8',
            ],
        ],
    ],

    'portal_layouts' => [
        '2col_narrow_wide' => [
            'label' => '2 cột — Hẹp · Rộng (Yahoo! 360° cổ điển)',
            'columns' => ['col_left', 'col_main'],
            'widths' => ['150px', '1fr'],
        ],
        '2col_wide_narrow' => [
            'label' => '2 cột — Rộng · Hẹp',
            'columns' => ['col_main', 'col_right'],
            'widths' => ['1fr', '150px'],
        ],
        '3col_narrow_wide_narrow' => [
            'label' => '3 cột — Hẹp · Rộng · Hẹp (Yahoo! 360° Plus phổ biến)',
            'columns' => ['col_left', 'col_main', 'col_right'],
            'widths' => ['150px', '1fr', '150px'],
        ],
        '3col_narrow_narrow_wide' => [
            'label' => '3 cột — Hẹp · Hẹp · Rộng',
            'columns' => ['col_left', 'col_right', 'col_main'],
            'widths' => ['150px', '150px', '1fr'],
        ],
        '3col_wide_narrow_narrow' => [
            'label' => '3 cột — Rộng · Hẹp · Hẹp',
            'columns' => ['col_main', 'col_left', 'col_right'],
            'widths' => ['1fr', '150px', '150px'],
        ],
    ],

    'blog_layouts' => [
        'left-sidebar' => '2 cột — Thanh bên trái (Yahoo! 360° cổ điển)',
        'right-sidebar' => '2 cột — Thanh bên phải',
        'three-column' => '3 cột — Phong cách Yahoo! 360° Plus',
    ],

    'blog_layout_map' => [
        'left-sidebar' => '2col_narrow_wide',
        'right-sidebar' => '2col_wide_narrow',
        'three-column' => '3col_narrow_wide_narrow',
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

    'cursors' => [
        'auto' => ['label' => 'Mặc định trình duyệt', 'css' => 'auto'],
        'pointer' => ['label' => 'Bàn tay cổ điển', 'css' => 'pointer'],
        'crosshair' => ['label' => 'Chữ thập tinh gọn', 'css' => 'crosshair'],
        'sparkle' => [
            'label' => 'Ngôi sao lấp lánh (Plus)',
            'css' => "url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24'%3E%3Cpath fill='%238b5cf6' stroke='%23ffffff' stroke-width='1.2' d='M12 2l2.6 6.4L21 11l-6.4 2.6L12 20l-2.6-6.4L3 11l6.4-2.6z'/%3E%3C/svg%3E\") 12 12, auto",
        ],
        'heart' => [
            'label' => 'Trái tim hồng Pastel',
            'css' => "url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='22' height='22' viewBox='0 0 24 24'%3E%3Cpath fill='%23ec4899' stroke='%23ffffff' stroke-width='1.2' d='M12 21s-7-4.5-9.2-9C1.1 8.5 3.3 4.5 7 4.5c2.2 0 4 1.3 5 3 1-1.7 2.8-3 5-3 3.7 0 5.9 4 4.2 7.5C19 16.5 12 21 12 21z'/%3E%3C/svg%3E\") 4 4, auto",
        ],
    ],

    // Tiêu chí lên mục "Blogger nổi bật" trang Cộng đồng, xét các bài công khai trong `days` ngày gần nhất.
    // Phải đạt đủ mọi mức; blog biên tập viên chọn tay thì không cần.
    'featured' => [
        'days' => 30,
        'min_posts' => 2,          // viết đều
        'min_commenters' => 3,     // lượt người khác (không tính tác giả) vào bình luận, đếm mỗi người một lần mỗi bài
        'min_views' => 100,        // tổng lượt xem, tối đa `view_limit` mỗi bài để một bài đột biến không đủ
        'view_limit' => 100,
        'profile_complete' => true, // có ảnh đại diện và câu giới thiệu
        'show' => 8,
    ],

    'blast_moods' => [
        'spoken' => ['label' => 'Nói', 'symbol' => '💬'],
        'yell' => ['label' => 'Hét lớn', 'symbol' => '📢'],
        'whisper' => ['label' => 'Thì thầm', 'symbol' => '🤫'],
        'thought' => ['label' => 'Suy nghĩ', 'symbol' => '💭'],
        'for_sale' => ['label' => 'Rao vặt', 'symbol' => '🏷️'],
        'quote' => ['label' => 'Trích dẫn', 'symbol' => '❝'],
    ],

    'posts_per_page_options' => [5, 10, 15, 20],

    'max_custom_modules' => 10,
    'max_custom_css_bytes' => 32768,
    'max_custom_css_rules' => 300,
    'max_custom_css_z_index' => 50,
    'trusted_media_origins' => [],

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

    // Ô chọn sở thích ở trang thiết lập (tối đa 10).
    'interests' => [
        'Máy tính/Internet', 'Âm nhạc', 'Điện ảnh', 'Đọc sách', 'Du lịch', 'Thể thao',
        'Game', 'Nhiếp ảnh', 'Hội họa', 'Thời trang', 'Ẩm thực', 'Mua sắm',
        'Thú cưng', 'Cây cảnh', 'Khiêu vũ', 'Ô tô/Xe máy', 'Sưu tầm', 'Học ngoại ngữ',
        'Hoạt động ngoài trời', 'Tán gẫu',
    ],

    'album_categories' => ['Gia đình', 'Bạn bè', 'Du lịch', 'Sự kiện', 'Phong cảnh', 'Khác'],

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

<?php

// Phần mềm ở trang /tai-ve. `y360:downloads:sync` chép bản phát hành mới nhất từ GitHub về đĩa public.
// Khóa `files`: phần đuôi tên tệp => nhãn hiển thị. public/install.sh và install.ps1 chọn tệp theo cùng phần đuôi.
return [
    'apps' => [
        'buzz-messenger' => [
            'name' => 'Buzz! Messenger',
            'repo' => 'saolabs/buzz-messenger',
            'description' => 'Ứng dụng nhắn tin trên máy tính theo phong cách Yahoo! Messenger: danh sách bạn, cửa sổ chat riêng, biểu tượng cảm xúc và BUZZ!',
            'files' => [
                'mac-arm64.dmg' => 'macOS (Apple Silicon), bản DMG',
                'mac-arm64.zip' => 'macOS (Apple Silicon), bản ZIP',
                'mac-x64.dmg' => 'macOS (Intel), bản DMG',
                'mac-x64.zip' => 'macOS (Intel), bản ZIP',
                'win-x64-setup.exe' => 'Windows 64-bit, bộ cài',
                'win-x64-portable.exe' => 'Windows 64-bit, chạy ngay không cần cài',
                'linux-x86_64.AppImage' => 'Linux 64-bit, AppImage',
                'linux-amd64.deb' => 'Linux 64-bit, gói DEB (Debian, Ubuntu)',
            ],
        ],
        'retro-browser' => [
            'name' => 'Retro Browser',
            'repo' => 'saolabs/retro-browser',
            'description' => 'Trình duyệt trên máy tính mang giao diện Internet Explorer 8 của thời Windows XP.',
            'files' => [
                'aarch64.dmg' => 'macOS (Apple Silicon), bản DMG',
                'x64-setup.exe' => 'Windows 64-bit, bộ cài',
                'x64_en-US.msi' => 'Windows 64-bit, gói MSI',
                'amd64.AppImage' => 'Linux 64-bit, AppImage',
                'amd64.deb' => 'Linux 64-bit, gói DEB (Debian, Ubuntu)',
                'x86_64.rpm' => 'Linux 64-bit, gói RPM (Fedora, openSUSE)',
            ],
        ],
    ],
];

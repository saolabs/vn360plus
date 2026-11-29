<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** SEO mặc định, sửa tiếp ở Admin → Thiết lập → SEO. Đã lưu thiết lập rồi thì không đè. */
return new class extends Migration
{
    public function up(): void
    {
        DB::connection(config('saola-admin.settings.connection'))->table(config('saola-admin.settings.table', 'saola_settings'))->insertOrIgnore([
            'group_key' => 'seo',
            'schema_version' => 1,
            'revision' => 1,
            'document' => json_encode([
                'values' => ['og_image_url' => '/static/saola/brand/og-image.png', 'indexable' => true],
                'localized' => ['vi' => [
                    'meta_title' => 'VN 360plus — Cộng đồng blog cá nhân kiểu Yahoo! 360° ngày ấy',
                    'meta_description' => 'Tạo blog cá nhân miễn phí: viết nhật ký, treo ảnh, bật bản nhạc mình thích, trang trí trang nhà và kết bạn như những ngày Yahoo! 360° Plus.',
                    'meta_keywords' => 'blog, blog cá nhân, nhật ký, yahoo 360, 360 plus, cộng đồng blogger, vn360plus',
                ]],
            ], JSON_UNESCAPED_UNICODE),
        ]);
        // `__site` được cache vĩnh viễn theo phiên bản; ghi thẳng bảng thì phải tự báo đổi.
        app(\Saola\Admin\Settings\PublicSettings::class)->refresh();
    }

    public function down(): void {}
};

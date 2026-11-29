<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Blog đã có sẵn nhận thêm "Bài mới nhất" và "Tâm trạng"; vị trí do normalizeSchema đặt.
        foreach (DB::table('blogs')->pluck('id') as $blogId) {
            foreach (['mod_latest' => ['latest', 'Bài mới nhất'], 'mod_moods' => ['moods', 'Tâm trạng']] as $key => [$type, $title]) {
                DB::table('blog_modules')->insertOrIgnore([
                    'blog_id' => $blogId,
                    'module_key' => $key,
                    'module_type' => $type,
                    'title' => $title,
                    'hide_title' => false,
                    'config' => '[]',
                    'is_visible' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        DB::table('blog_modules')->whereIn('module_key', ['mod_latest', 'mod_moods'])->delete();
    }
};

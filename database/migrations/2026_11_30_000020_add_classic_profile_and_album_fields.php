<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->json('interests')->nullable();
            $table->json('extra_avatars')->nullable();
        });
        Schema::table('album_settings', function (Blueprint $table): void {
            $table->string('category', 40)->nullable();
            $table->unsignedSmallInteger('position')->default(0);
        });

        // Blog đã có sẵn cũng nhận module "Đồng hồ" (ẩn, chủ blog tự bật).
        foreach (DB::table('blogs')->pluck('id') as $blogId) {
            DB::table('blog_modules')->insertOrIgnore([
                'blog_id' => $blogId,
                'module_key' => 'mod_clock',
                'module_type' => 'clock',
                'title' => 'Đồng hồ',
                'hide_title' => false,
                'config' => '[]',
                'is_visible' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('blog_modules')->where('module_key', 'mod_clock')->delete();
        Schema::table('album_settings', fn (Blueprint $table) => $table->dropColumn(['category', 'position']));
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn(['interests', 'extra_avatars']));
    }
};

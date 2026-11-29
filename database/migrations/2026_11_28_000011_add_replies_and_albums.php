<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('comments', function (Blueprint $table): void {
            $table->foreignId('parent_id')->nullable()->constrained('comments')->nullOnDelete();
        });

        Schema::table('media_assets', function (Blueprint $table): void {
            $table->string('album', 80)->nullable();
            $table->string('caption', 200)->nullable();
        });

        // Blog đã có sẵn cũng nhận module "Ảnh Blog".
        foreach (DB::table('blogs')->pluck('id') as $blogId) {
            DB::table('blog_modules')->insertOrIgnore([
                'blog_id' => $blogId,
                'module_key' => 'mod_photos',
                'module_type' => 'photos',
                'title' => 'Ảnh Blog',
                'hide_title' => false,
                'config' => '[]',
                'is_visible' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('blog_modules')->where('module_key', 'mod_photos')->delete();
        Schema::table('media_assets', fn (Blueprint $table) => $table->dropColumn(['album', 'caption']));
        Schema::table('comments', fn (Blueprint $table) => $table->dropConstrainedForeignId('parent_id'));
    }
};

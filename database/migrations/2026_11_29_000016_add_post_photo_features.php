<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->foreignId('quoted_post_id')->nullable()->constrained('posts')->nullOnDelete();
        });
        Schema::table('users', function (Blueprint $table) {
            $table->string('intro_video', 200)->nullable();
        });
        Schema::create('media_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('media_asset_id')->constrained('media_assets')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('content', 600);
            $table->timestamps();
            $table->index(['media_asset_id', 'id']);
        });
        // Album không có dòng ở đây là công khai.
        Schema::create('album_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blog_id')->constrained('blogs')->cascadeOnDelete();
            $table->string('name', 80);
            $table->string('visibility', 20);
            $table->timestamps();
            $table->unique(['blog_id', 'name']);
        });
        Schema::create('blog_daily_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blog_id')->constrained('blogs')->cascadeOnDelete();
            $table->date('day');
            $table->unsignedInteger('views')->default(0);
            $table->unique(['blog_id', 'day']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_daily_stats');
        Schema::dropIfExists('album_settings');
        Schema::dropIfExists('media_comments');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('intro_video'));
        Schema::table('posts', fn (Blueprint $table) => $table->dropConstrainedForeignId('quoted_post_id'));
    }
};

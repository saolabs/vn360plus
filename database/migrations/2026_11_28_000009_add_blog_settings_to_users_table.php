<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('blog_title', 120)->nullable()->after('header_image_path');
            $table->string('blog_description', 300)->nullable()->after('blog_title');
            $table->string('blog_signature', 300)->nullable()->after('blog_description');
            $table->string('blog_layout', 30)->default('left-sidebar')->after('blog_signature');
            $table->string('blog_font', 30)->default('tahoma')->after('blog_layout');
            $table->string('blog_bg_pattern', 30)->default('none')->after('blog_font');
            $table->unsignedTinyInteger('posts_per_page')->default(10)->after('blog_bg_pattern');
            $table->string('default_visibility', 20)->default('public')->after('posts_per_page');
            $table->boolean('default_allow_comments')->default(true)->after('default_visibility');
            $table->json('blog_modules')->nullable()->after('default_allow_comments');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'blog_title',
                'blog_description',
                'blog_signature',
                'blog_layout',
                'blog_font',
                'blog_bg_pattern',
                'posts_per_page',
                'default_visibility',
                'default_allow_comments',
                'blog_modules',
            ]);
        });
    }
};

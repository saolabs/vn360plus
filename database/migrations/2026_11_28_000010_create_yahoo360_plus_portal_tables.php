<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blogs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('slug', 64)->unique();
            $table->string('title', 120);
            $table->string('subtitle', 255)->nullable();
            $table->json('profile_meta')->nullable();
            $table->string('layout_preset', 40)->default('3col_narrow_wide_narrow');
            $table->json('layout_schema')->nullable();
            $table->unsignedBigInteger('active_theme_id')->nullable();
            $table->json('audio_config')->nullable();
            $table->unsignedBigInteger('pageview_count')->default(0);
            $table->timestamps();
        });

        Schema::create('blog_themes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('blog_id')->constrained('blogs')->cascadeOnDelete();
            $table->string('base_preset_id', 50)->default('classic');
            $table->json('design_tokens')->nullable();
            $table->text('raw_custom_css')->nullable();
            $table->text('sanitized_css')->nullable();
            $table->string('css_hash', 64)->nullable();
            $table->timestamps();
        });

        Schema::create('blog_modules', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('blog_id')->constrained('blogs')->cascadeOnDelete();
            $table->string('module_key', 64);
            $table->string('module_type', 40);
            $table->string('title', 80);
            $table->boolean('hide_title')->default(false);
            $table->json('config')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->timestamps();

            $table->unique(['blog_id', 'module_key']);
            $table->index(['blog_id', 'module_type']);
        });

        Schema::create('folders', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('blog_id')->constrained('blogs')->cascadeOnDelete();
            $table->string('name', 80);
            $table->string('slug', 96);
            $table->string('description', 255)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['blog_id', 'slug']);
        });

        Schema::create('guestbook_entries', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('blog_id')->constrained('blogs')->cascadeOnDelete();
            $table->foreignId('author_id')->constrained('users')->cascadeOnDelete();
            $table->text('content');
            $table->boolean('is_private')->default(false);
            $table->timestamps();

            $table->index(['blog_id', 'id']);
        });

        Schema::create('favorite_blogs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('blog_id')->constrained('blogs')->cascadeOnDelete();
            $table->foreignId('target_blog_id')->constrained('blogs')->cascadeOnDelete();
            $table->string('note', 160)->nullable();
            $table->timestamps();

            $table->unique(['blog_id', 'target_blog_id']);
        });

        Schema::create('layout_revisions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('blog_id')->constrained('blogs')->cascadeOnDelete();
            $table->string('layout_preset', 40);
            $table->json('layout_schema');
            $table->timestamp('created_at')->nullable();

            $table->index(['blog_id', 'id']);
        });

        Schema::create('media_assets', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('blog_id')->nullable()->constrained('blogs')->nullOnDelete();
            $table->string('kind', 24)->default('image');
            $table->string('disk', 32)->default('public');
            $table->string('path', 255);
            $table->string('original_name', 255);
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('size_bytes')->default(0);
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->string('sha256', 64)->nullable();
            $table->timestamps();

            $table->index(['user_id', 'kind']);
        });

        Schema::create('blog_reports', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('blog_id')->constrained('blogs')->cascadeOnDelete();
            $table->foreignId('reporter_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('reason', 60);
            $table->text('details')->nullable();
            $table->string('status', 24)->default('open');
            $table->timestamps();
        });

        Schema::table('posts', function (Blueprint $table): void {
            $table->foreignId('folder_id')->nullable()->after('user_id')->constrained('folders')->nullOnDelete();
            $table->boolean('is_highlighted')->default(false)->after('allow_comments');
            $table->json('content_blocks')->nullable()->after('content_html');
        });

        Schema::table('blasts', function (Blueprint $table): void {
            $table->string('mood_type', 24)->default('spoken')->after('icon');
        });
    }

    public function down(): void
    {
        Schema::table('blasts', function (Blueprint $table): void {
            $table->dropColumn('mood_type');
        });

        Schema::table('posts', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('folder_id');
            $table->dropColumn(['is_highlighted', 'content_blocks']);
        });

        Schema::dropIfExists('blog_reports');
        Schema::dropIfExists('media_assets');
        Schema::dropIfExists('layout_revisions');
        Schema::dropIfExists('favorite_blogs');
        Schema::dropIfExists('guestbook_entries');
        Schema::dropIfExists('folders');
        Schema::dropIfExists('blog_modules');
        Schema::dropIfExists('blog_themes');
        Schema::dropIfExists('blogs');
    }
};

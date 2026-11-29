<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $owner = fn (Blueprint $table, string $column = 'user_id') => $table->foreignId($column)->constrained('users')->cascadeOnDelete();

        Schema::create('interest_groups', function (Blueprint $table) use ($owner) {
            $table->id();
            $owner($table, 'owner_id');
            $table->string('slug', 90)->unique();
            $table->string('name', 80);
            $table->string('description', 500)->default('');
            $table->timestamps();
        });
        Schema::create('group_members', function (Blueprint $table) use ($owner) {
            $table->id();
            $table->foreignId('group_id')->constrained('interest_groups')->cascadeOnDelete();
            $owner($table);
            $table->timestamps();
            $table->unique(['group_id', 'user_id']);
        });
        Schema::create('group_topics', function (Blueprint $table) use ($owner) {
            $table->id();
            $table->foreignId('group_id')->constrained('interest_groups')->cascadeOnDelete();
            $owner($table);
            $table->string('title', 160);
            $table->text('body');
            $table->timestamp('last_activity_at');
            $table->timestamps();
            $table->index(['group_id', 'last_activity_at']);
        });
        Schema::create('group_replies', function (Blueprint $table) use ($owner) {
            $table->id();
            $table->foreignId('topic_id')->constrained('group_topics')->cascadeOnDelete();
            $owner($table);
            $table->string('content', 2000);
            $table->timestamps();
            $table->index(['topic_id', 'id']);
        });
        Schema::create('testimonials', function (Blueprint $table) use ($owner) {
            $table->id();
            $owner($table, 'subject_id');
            $owner($table, 'author_id');
            $table->string('content', 600);
            // Trống = chủ hồ sơ chưa duyệt.
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            $table->unique(['subject_id', 'author_id']);
        });
        Schema::create('reviews', function (Blueprint $table) use ($owner) {
            $table->id();
            $owner($table);
            $table->string('kind', 16);
            $table->string('title', 160);
            $table->unsignedTinyInteger('rating');
            $table->string('content', 2000);
            $table->timestamps();
            $table->index(['kind', 'id']);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('last_seen_at')->nullable();
            $table->boolean('show_online')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn(['last_seen_at', 'show_online']));
        foreach (['reviews', 'testimonials', 'group_replies', 'group_topics', 'group_members', 'interest_groups'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};

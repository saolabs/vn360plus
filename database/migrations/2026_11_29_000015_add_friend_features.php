<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Sổ đen: một chiều, nhưng chặn tương tác cả hai phía.
        Schema::create('user_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blocker_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('blocked_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['blocker_id', 'blocked_id']);
            $table->index('blocked_id');
        });
        // user_id xếp friend_id vào một nhóm (gia đình, bạn thân); mỗi người tự xếp theo ý mình.
        Schema::create('friend_circles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('friend_id')->constrained('users')->cascadeOnDelete();
            $table->string('circle', 16);
            $table->timestamps();
            $table->unique(['user_id', 'friend_id']);
        });
        Schema::create('blast_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blast_id')->constrained('blasts')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('content', 300);
            $table->timestamps();
            $table->index(['blast_id', 'id']);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('notices_seen_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('notices_seen_at');
        });
        Schema::dropIfExists('blast_replies');
        Schema::dropIfExists('friend_circles');
        Schema::dropIfExists('user_blocks');
    }
};

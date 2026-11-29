<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chat_messages', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('recipient_id')->constrained('users')->cascadeOnDelete();
            $table->string('type', 8)->default('text');
            $table->string('body', 2000)->default('');
            // Mã do ứng dụng sinh: gửi lại sau khi rớt mạng không tạo tin trùng.
            $table->string('client_id', 64)->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->unique(['sender_id', 'client_id']);
            $table->index(['sender_id', 'recipient_id', 'id']);
            $table->index(['recipient_id', 'read_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
    }
};

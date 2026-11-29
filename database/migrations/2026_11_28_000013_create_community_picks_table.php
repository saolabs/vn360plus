<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Phần chọn tay của trang Cộng đồng: blogger nổi bật (featured) và thông báo biên tập (notice).
        Schema::create('community_picks', function (Blueprint $table): void {
            $table->id();
            $table->string('kind', 16)->index();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('title', 160)->nullable();
            $table->string('body', 600)->nullable();
            $table->string('url', 500)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('community_picks');
    }
};

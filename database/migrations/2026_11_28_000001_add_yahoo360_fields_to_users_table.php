<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 30)->unique()->after('id');
            $table->string('display_name', 80)->nullable()->after('name');
            $table->string('avatar_path', 255)->nullable()->after('display_name');
            $table->string('tagline', 160)->nullable()->after('avatar_path');
            $table->text('about')->nullable()->after('tagline');
            $table->string('location', 100)->nullable()->after('about');
            $table->date('birthday')->nullable()->after('location');
            $table->string('gender', 20)->nullable()->after('birthday');
            $table->string('theme', 30)->default('classic')->after('gender');
            $table->boolean('is_plus')->default(false)->after('theme');
            $table->string('header_image_path', 255)->nullable()->after('is_plus');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'username',
                'display_name',
                'avatar_path',
                'tagline',
                'about',
                'location',
                'birthday',
                'gender',
                'theme',
                'is_plus',
                'header_image_path',
            ]);
        });
    }
};

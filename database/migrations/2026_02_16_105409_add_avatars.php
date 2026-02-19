<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // User avatar for website profile
        Schema::table('users', function (Blueprint $table) {
            $table->string('avatar')->nullable()->after('email');
        });

        // Telegram profile photo URL for detected chats/users
        Schema::table('telegram_detected_chats', function (Blueprint $table) {
            $table->string('profile_photo_url')->nullable()->after('last_name');
            $table->string('profile_photo_file_id')->nullable()->after('profile_photo_url');
        });

        // Telegram avatar in forward logs for quick display
        Schema::table('forward_logs', function (Blueprint $table) {
            $table->string('from_avatar_url')->nullable()->after('from_username');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('avatar');
        });

        Schema::table('telegram_detected_chats', function (Blueprint $table) {
            $table->dropColumn(['profile_photo_url', 'profile_photo_file_id']);
        });

        Schema::table('forward_logs', function (Blueprint $table) {
            $table->dropColumn('from_avatar_url');
        });
    }
};
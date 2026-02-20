<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('app_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('type'); // smtp, scheduled, reminder, ai_bot, system
            $table->string('title');
            $table->text('body');
            $table->json('data')->nullable(); // extra metadata
            $table->string('icon')->nullable(); // icon class/name
            $table->string('action_url')->nullable(); // link to related resource
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->index(['company_id', 'is_read', 'created_at']);
            $table->index(['user_id', 'is_read', 'created_at']);
            $table->index('type');
        });

        Schema::create('notification_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->boolean('notifications_enabled')->default(true);  // master toggle
            $table->boolean('smtp_notifications')->default(true);     // email on schedule success / reminders
            $table->boolean('schedule_notifications')->default(true); // in-app noti for schedule success
            $table->boolean('reminder_notifications')->default(true); // subscription expiry reminders
            $table->boolean('ai_bot_notifications')->default(false);  // placeholder for future AI bot
            $table->timestamps();

            $table->unique('company_id');
        });

        // Add notification template settings to site_settings (admin-configurable messages)
        // These will be stored as site_settings rows via SiteSetting::set()
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_settings');
        Schema::dropIfExists('app_notifications');
    }
};
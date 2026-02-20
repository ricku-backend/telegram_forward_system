<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop old tables if they exist
        Schema::dropIfExists('reminder_logs');
        Schema::dropIfExists('reminders');
        Schema::dropIfExists('reminder_bots');

        // ─── Reminder Bots (separate from forwarding bots) ───
        Schema::create('reminder_bots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('bot_token');                    // encrypted
            $table->string('bot_username')->nullable();
            $table->string('webhook_token', 64)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // ─── Reminder Bot Detected Chats (groups + users auto-detected via webhook) ───
        Schema::create('reminder_detected_chats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reminder_bot_id')->constrained()->cascadeOnDelete();
            $table->string('chat_id');                    // telegram chat_id
            $table->string('chat_type');                  // private, group, supergroup
            $table->string('chat_title')->nullable();     // group name
            $table->string('username')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('profile_photo_url')->nullable();
            $table->string('profile_photo_file_id')->nullable();
            $table->boolean('is_forum')->default(false);
            $table->json('topics')->nullable();           // [{id, name, last_seen_at}]
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();

            $table->unique(['reminder_bot_id', 'chat_id']);
            $table->index('chat_type');
        });

        // ─── Reminder Bot Groups (auto-detected when bot added to group) ───
        Schema::create('reminder_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reminder_bot_id')->constrained()->cascadeOnDelete();
            $table->string('group_name');
            $table->string('group_chat_id');
            $table->string('message_thread_id')->nullable();  // topic ID
            $table->string('topic_name')->nullable();
            $table->boolean('is_forum')->default(false);
            $table->string('group_type')->default('group');
            $table->boolean('is_active')->default(true);
            $table->boolean('auto_detected')->default(false);
            $table->timestamp('last_activity_at')->nullable();
            $table->timestamps();

            $table->index(['reminder_bot_id', 'group_chat_id']);
        });

        // ─── Reminders (the actual reminder entries) ───
        Schema::create('reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reminder_bot_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();

            // Target: which group + optional topic to send in
            $table->unsignedBigInteger('reminder_group_id')->nullable();
            $table->string('target_group_chat_id');       // telegram group chat_id
            $table->string('target_thread_id')->nullable(); // topic thread_id

            // Customer being reminded (detected user)
            $table->string('customer_name');
            $table->string('telegram_username')->nullable();
            $table->string('telegram_user_id');           // user's chat_id for @mention
            $table->string('profile_photo_url')->nullable();

            // Reminder content
            $table->string('subject');
            $table->text('message');
            $table->string('type')->default('subscription'); // subscription, expiry, payment, custom, general
            $table->string('priority')->default('normal');   // low, normal, high, urgent

            // Scheduling
            $table->date('expires_at')->nullable();
            $table->json('remind_days_before')->nullable();  // [7,3,1]
            $table->boolean('send_on_expiry')->default(true);
            $table->json('days_sent')->nullable();           // track which days already sent

            // Status
            $table->string('status')->default('active');     // active, paused, completed, cancelled, renewed
            $table->boolean('is_recurring')->default(false);
            $table->timestamp('last_sent_at')->nullable();
            $table->timestamp('renewed_at')->nullable();
            $table->date('original_expires_at')->nullable(); // before renewal
            $table->text('notes')->nullable();
            $table->json('metadata')->nullable();

            $table->timestamps();

            $table->index(['company_id', 'status']);
            $table->index(['expires_at', 'status']);
            $table->index('reminder_bot_id');
        });

        // ─── Reminder Logs (audit trail) ───
        Schema::create('reminder_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reminder_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reminder_bot_id')->constrained()->cascadeOnDelete();
            $table->string('action');                     // sent, send_failed, renewed, created, deleted, instant_sent
            $table->string('target_chat_id');
            $table->string('target_thread_id')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('telegram_username')->nullable();
            $table->text('message_sent')->nullable();
            $table->text('error_message')->nullable();
            $table->string('triggered_by')->default('system'); // system, manual, instant
            $table->foreignId('triggered_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('action');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reminder_logs');
        Schema::dropIfExists('reminders');
        Schema::dropIfExists('reminder_groups');
        Schema::dropIfExists('reminder_detected_chats');
        Schema::dropIfExists('reminder_bots');
    }
};
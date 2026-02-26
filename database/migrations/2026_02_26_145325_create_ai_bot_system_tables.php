<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ─── AI Bots ───
        Schema::create('ai_bots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('bot_token');                    // encrypted
            $table->string('bot_username')->nullable();
            $table->string('webhook_token', 64)->unique();
            $table->boolean('is_active')->default(true);
            $table->text('welcome_message')->nullable();  // /start reply
            $table->text('default_reply')->nullable();    // fallback when no keyword matches
            $table->boolean('respond_in_groups')->default(true);
            $table->boolean('respond_in_private')->default(true);
            $table->integer('auto_delete_logs_days')->nullable(); // null = never
            $table->timestamps();
        });

        // ─── AI Bot Detected Chats (groups + users auto-detected via webhook) ───
        Schema::create('ai_bot_detected_chats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ai_bot_id')->constrained()->cascadeOnDelete();
            $table->string('chat_id');
            $table->string('chat_type');                  // private, group, supergroup
            $table->string('chat_title')->nullable();
            $table->string('username')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('profile_photo_url')->nullable();
            $table->string('profile_photo_file_id')->nullable();
            $table->boolean('is_forum')->default(false);
            $table->json('topics')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();

            $table->unique(['ai_bot_id', 'chat_id']);
            $table->index('chat_type');
        });

        // ─── AI Bot Groups ───
        Schema::create('ai_bot_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ai_bot_id')->constrained()->cascadeOnDelete();
            $table->string('group_name');
            $table->string('group_chat_id');
            $table->string('message_thread_id')->nullable();
            $table->string('topic_name')->nullable();
            $table->boolean('is_forum')->default(false);
            $table->string('group_type')->default('group');
            $table->boolean('is_active')->default(true);
            $table->boolean('auto_detected')->default(false);
            $table->timestamp('last_activity_at')->nullable();
            $table->timestamps();

            $table->index(['ai_bot_id', 'group_chat_id']);
        });

        // ─── AI Bot Keywords ───
        Schema::create('ai_bot_keywords', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ai_bot_id')->constrained()->cascadeOnDelete();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('keyword');                    // the trigger word/phrase
            $table->string('match_type')->default('contains'); // exact, contains, starts_with, regex
            $table->boolean('case_sensitive')->default(false);
            $table->string('reply_type')->default('text'); // text, image, video, audio, file
            $table->text('reply_text')->nullable();        // text/caption
            $table->string('reply_media_path')->nullable(); // stored file path
            $table->string('reply_media_original_name')->nullable();
            $table->string('reply_media_mime')->nullable();
            $table->unsignedBigInteger('reply_media_size')->nullable();
            $table->json('buttons')->nullable();           // [{text, action_type, action_value, reply_type, reply_text, reply_media_path, ...}]
            $table->integer('priority')->default(0);       // higher = checked first
            $table->boolean('is_active')->default(true);
            $table->boolean('respond_in_groups')->default(true);
            $table->boolean('respond_in_private')->default(true);
            $table->unsignedBigInteger('hit_count')->default(0);
            $table->timestamps();

            $table->index(['ai_bot_id', 'is_active']);
            $table->index('keyword');
        });

        // ─── AI Bot Logs ───
        Schema::create('ai_bot_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ai_bot_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('keyword_id')->nullable();
            $table->string('chat_id');
            $table->string('chat_type');                  // private, group, supergroup
            $table->string('chat_title')->nullable();
            $table->string('username')->nullable();
            $table->string('first_name')->nullable();
            $table->string('user_id')->nullable();        // telegram user id
            $table->string('message_thread_id')->nullable();
            $table->text('incoming_text')->nullable();     // what the user typed
            $table->string('matched_keyword')->nullable(); // which keyword matched
            $table->string('match_type')->nullable();
            $table->string('action');                      // replied, no_match, button_clicked, start, error
            $table->string('reply_type')->nullable();      // text, image, video, audio, file
            $table->text('reply_sent')->nullable();        // what was sent back
            $table->text('error_message')->nullable();
            $table->string('button_clicked')->nullable();  // which button was clicked
            $table->timestamps();

            $table->index('ai_bot_id');
            $table->index('created_at');
            $table->index('action');

            $table->foreign('keyword_id')->references('id')->on('ai_bot_keywords')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_bot_logs');
        Schema::dropIfExists('ai_bot_keywords');
        Schema::dropIfExists('ai_bot_groups');
        Schema::dropIfExists('ai_bot_detected_chats');
        Schema::dropIfExists('ai_bots');
    }
};
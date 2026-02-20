<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ─── Reminder Bots ───
        Schema::create('reminder_bots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->text('bot_token');
            $table->string('bot_username')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // ─── Reminders ───
        Schema::create('reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->foreignId('reminder_bot_id')->constrained('reminder_bots')->onDelete('cascade');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');

            $table->string('customer_name');
            $table->string('telegram_username')->nullable();
            $table->string('telegram_chat_id')->nullable();
            $table->string('profile_photo_url')->nullable();

            $table->string('subject');
            $table->text('message');
            $table->string('type')->default('subscription'); // subscription, custom, expiry, payment, general
            $table->string('priority')->default('normal');    // low, normal, high, urgent

            $table->date('expires_at')->nullable();
            $table->json('remind_days_before')->nullable();   // e.g. [7,3,1]
            $table->boolean('send_on_expiry')->default(true);

            $table->boolean('is_instant')->default(false);
            $table->timestamp('instant_sent_at')->nullable();

            $table->string('status')->default('active');      // active, paused, completed, cancelled
            $table->json('metadata')->nullable();              // extra business data
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['company_id', 'status']);
            $table->index(['expires_at', 'status']);
        });

        // ─── Reminder Logs (audit) ───
        Schema::create('reminder_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reminder_id')->constrained('reminders')->onDelete('cascade');
            $table->foreignId('reminder_bot_id')->constrained('reminder_bots')->onDelete('cascade');
            $table->foreignId('company_id')->constrained()->onDelete('cascade');

            $table->string('telegram_chat_id')->nullable();
            $table->string('telegram_username')->nullable();
            $table->string('customer_name')->nullable();

            $table->string('action');        // sent, failed, instant_sent, expired, cancelled
            $table->text('message_sent')->nullable();
            $table->text('error_message')->nullable();
            $table->string('status');        // success, failed

            $table->timestamps();

            $table->index(['company_id', 'created_at']);
            $table->index(['reminder_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reminder_logs');
        Schema::dropIfExists('reminders');
        Schema::dropIfExists('reminder_bots');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscribers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('subscription_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('plan_id')->nullable()->constrained('subscription_plans')->onDelete('set null');

            // Customer info
            $table->string('customer_name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('telegram_user_id')->nullable();
            $table->string('telegram_username')->nullable();
            $table->string('profile_photo_url')->nullable();

            // Subscription info
            $table->string('status')->default('active'); // active, expired, cancelled, trial
            $table->timestamp('subscribed_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_trial')->default(false);
            $table->timestamp('trial_ends_at')->nullable();

            // Reminder linkage
            $table->foreignId('reminder_id')->nullable()->constrained()->onDelete('set null');
            $table->boolean('auto_reminder_created')->default(false);

            // Notification preferences
            $table->boolean('notify_via_email')->default(true);
            $table->boolean('notify_via_notification')->default(true);
            $table->boolean('notify_via_telegram')->default(false); // only when telegram_user_id is set
            $table->string('reminder_days_before')->nullable(); // comma-separated: "30,14,7,3,1"

            $table->text('notes')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['company_id', 'status']);
            $table->index('email');
            $table->index('telegram_user_id');
            $table->index('plan_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscribers');
    }
};
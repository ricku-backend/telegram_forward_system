<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reminders', function (Blueprint $table) {
            if (!Schema::hasColumn('reminders', 'telegram_user_id')) {
                $table->string('telegram_user_id')->nullable()->after('telegram_username');
            }
            if (!Schema::hasColumn('reminders', 'reminder_group_id')) {
                $table->foreignId('reminder_group_id')->nullable()->after('reminder_bot_id');
            }
            if (!Schema::hasColumn('reminders', 'target_group_chat_id')) {
                $table->string('target_group_chat_id')->nullable()->after('reminder_group_id');
            }
            if (!Schema::hasColumn('reminders', 'target_thread_id')) {
                $table->string('target_thread_id')->nullable()->after('target_group_chat_id');
            }
            if (!Schema::hasColumn('reminders', 'is_recurring')) {
                $table->boolean('is_recurring')->default(false)->after('status');
            }
            if (!Schema::hasColumn('reminders', 'last_sent_at')) {
                $table->timestamp('last_sent_at')->nullable()->after('is_recurring');
            }
            if (!Schema::hasColumn('reminders', 'renewed_at')) {
                $table->timestamp('renewed_at')->nullable()->after('last_sent_at');
            }
            if (!Schema::hasColumn('reminders', 'original_expires_at')) {
                $table->date('original_expires_at')->nullable()->after('renewed_at');
            }
            if (!Schema::hasColumn('reminders', 'days_sent')) {
                $table->json('days_sent')->nullable()->after('send_on_expiry');
            }
            // New fields for forward plan integration
            if (!Schema::hasColumn('reminders', 'source')) {
                $table->string('source')->default('manual')->after('type');
                // manual, forward_plan, custom
            }
            if (!Schema::hasColumn('reminders', 'subscription_id')) {
                $table->foreignId('subscription_id')->nullable()->after('source');
            }
            if (!Schema::hasColumn('reminders', 'plan_months')) {
                $table->integer('plan_months')->nullable()->after('subscription_id');
            }
            if (!Schema::hasColumn('reminders', 'plan_price')) {
                $table->decimal('plan_price', 10, 2)->nullable()->after('plan_months');
            }
            if (!Schema::hasColumn('reminders', 'is_trial')) {
                $table->boolean('is_trial')->default(false)->after('plan_price');
            }
            if (!Schema::hasColumn('reminders', 'trial_ends_at')) {
                $table->date('trial_ends_at')->nullable()->after('is_trial');
            }
            if (!Schema::hasColumn('reminders', 'auto_renew')) {
                $table->boolean('auto_renew')->default(false)->after('trial_ends_at');
            }
            if (!Schema::hasColumn('reminders', 'payment_status')) {
                $table->string('payment_status')->default('none')->after('auto_renew');
                // none, pending, confirmed, rejected
            }
            if (!Schema::hasColumn('reminders', 'payment_confirmed_at')) {
                $table->timestamp('payment_confirmed_at')->nullable()->after('payment_status');
            }
            if (!Schema::hasColumn('reminders', 'payment_reference')) {
                $table->string('payment_reference')->nullable()->after('payment_confirmed_at');
            }
        });

        // Add reminder_logs missing columns
        Schema::table('reminder_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('reminder_logs', 'target_chat_id')) {
                $table->string('target_chat_id')->nullable()->after('action');
            }
            if (!Schema::hasColumn('reminder_logs', 'target_thread_id')) {
                $table->string('target_thread_id')->nullable()->after('target_chat_id');
            }
            if (!Schema::hasColumn('reminder_logs', 'triggered_by')) {
                $table->string('triggered_by')->nullable()->after('error_message');
            }
            if (!Schema::hasColumn('reminder_logs', 'triggered_by_user_id')) {
                $table->unsignedBigInteger('triggered_by_user_id')->nullable()->after('triggered_by');
            }
        });
    }

    public function down(): void
    {
        Schema::table('reminders', function (Blueprint $table) {
            $cols = [
                'source', 'subscription_id', 'plan_months', 'plan_price',
                'is_trial', 'trial_ends_at', 'auto_renew',
                'payment_status', 'payment_confirmed_at', 'payment_reference',
            ];
            foreach ($cols as $col) {
                if (Schema::hasColumn('reminders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
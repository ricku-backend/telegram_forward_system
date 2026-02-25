<?php

namespace App\Services;

use App\Models\ReminderBot;
use App\Models\ReminderDetectedChat;
use App\Models\ReminderGroup;
use App\Models\Reminder;
use App\Models\ReminderLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ReminderBotService
{
    /**
     * Set webhook for a reminder bot.
     */
    public function setWebhook(ReminderBot $bot): array
    {
        $url = route('reminder-bot.webhook', ['webhook_token' => $bot->webhook_token]);

        $response = Http::post("https://api.telegram.org/bot{$bot->bot_token}/setWebhook", [
            'url' => $url,
            'allowed_updates' => ['message', 'edited_message', 'my_chat_member', 'chat_member', 'callback_query'],
        ]);

        if ($response->successful() && ($response->json('ok') ?? false)) {
            return ['success' => true, 'message' => 'Webhook set successfully'];
        }

        return ['success' => false, 'message' => $response->json('description') ?? 'Unknown error'];
    }

    /**
     * Remove webhook for a reminder bot.
     */
    public function removeWebhook(ReminderBot $bot): array
    {
        $response = Http::post("https://api.telegram.org/bot{$bot->bot_token}/removeWebhook");

        return [
            'success' => $response->successful() && ($response->json('ok') ?? false),
            'message' => $response->json('description') ?? 'Done',
        ];
    }

    /**
     * Process incoming webhook update.
     */
    public function processWebhook(array $data, ReminderBot $bot): void
    {
        try {
            // Handle bot added/removed from group
            if (isset($data['my_chat_member'])) {
                $this->handleMyChatMember($data['my_chat_member'], $bot);
                return;
            }

            // Handle callback queries (button clicks like Pay Now)
            if (isset($data['callback_query'])) {
                $this->handleCallbackQuery($data['callback_query'], $bot);
                return;
            }

            $message = $data['message'] ?? null;
            if (!$message) return;

            $chat = $message['chat'] ?? [];
            $from = $message['from'] ?? [];
            $chatId = (string) ($chat['id'] ?? '');
            $chatType = $chat['type'] ?? 'unknown';
            $threadId = $message['message_thread_id'] ?? null;
            $isTopicMessage = $message['is_topic_message'] ?? false;
            $isForum = $chat['is_forum'] ?? false;
            $forumTopicCreated = $message['forum_topic_created'] ?? null;

            // Auto-detect group
            if (in_array($chatType, ['group', 'supergroup'])) {
                $this->autoDetectGroup($chat, $bot, $threadId, $isTopicMessage, $isForum, $forumTopicCreated);
            }

            // Auto-detect user who sent the message
            if (!empty($from['id'])) {
                $this->autoDetectUser($from, $bot);
            }

            // Handle /getid command
            $text = $message['text'] ?? '';
            if (str_starts_with(strtolower(trim($text)), '/getid')) {
                $this->handleGetIdCommand($message, $bot, $threadId, $isForum);
            }

        } catch (\Exception $e) {
            Log::error("ReminderBot webhook error: " . $e->getMessage());
        }
    }

    /**
     * Handle callback query (inline button press).
     *
     * ★ FIX: Added handlers for call_ and email_ callbacks since
     *   Telegram does not support tel: or mailto: URL schemes in inline buttons.
     */
    protected function handleCallbackQuery(array $callback, ReminderBot $bot): void
    {
        $data = $callback['data'] ?? '';
        $callbackId = $callback['id'] ?? '';
        $from = $callback['from'] ?? [];
        $userId = (string) ($from['id'] ?? '');
        $username = $from['username'] ?? null;

        // pay_{reminder_id}
        if (preg_match('/^pay_(\d+)$/', $data, $matches)) {
            $reminderId = (int) $matches[1];
            $reminder = Reminder::find($reminderId);

            if ($reminder && $reminder->reminder_bot_id === $bot->id) {
                // Send payment info to the group
                $this->sendPaymentInfo($reminder);

                // Mark payment as pending
                $reminder->update(['payment_status' => 'pending']);

                // Send confirmation callback
                $confirmMsg = "✅ *Payment Confirmation Received*\n\n";
                $confirmMsg .= "👤 @{$username} has confirmed payment for:\n";
                $confirmMsg .= "📌 *{$reminder->subject}*\n\n";
                $confirmMsg .= "⏳ _Please wait while our team verifies your payment._\n";
                $confirmMsg .= "_You will be notified once your subscription is renewed._\n\n";
                $confirmMsg .= "📎 Reference: REM-{$reminder->id}";

                $params = [
                    'chat_id' => $reminder->target_group_chat_id,
                    'text' => $confirmMsg,
                    'parse_mode' => 'Markdown',
                ];
                if ($reminder->target_thread_id) {
                    $params['message_thread_id'] = (int) $reminder->target_thread_id;
                }

                Http::post("https://api.telegram.org/bot{$bot->bot_token}/sendMessage", $params);

                ReminderLog::create([
                    'reminder_id' => $reminder->id,
                    'reminder_bot_id' => $bot->id,
                    'action' => 'payment_clicked',
                    'target_chat_id' => $reminder->target_group_chat_id,
                    'target_thread_id' => $reminder->target_thread_id,
                    'customer_name' => $reminder->customer_name,
                    'telegram_username' => $username,
                    'message_sent' => "Pay Now clicked by @{$username}",
                    'triggered_by' => 'callback',
                ]);
            }

            // Answer callback to remove loading spinner
            Http::post("https://api.telegram.org/bot{$bot->bot_token}/answerCallbackQuery", [
                'callback_query_id' => $callbackId,
                'text' => '💳 Payment info sent!',
            ]);
        }

        // details_{reminder_id}
        if (preg_match('/^details_(\d+)$/', $data, $matches)) {
            $reminderId = (int) $matches[1];
            $reminder = Reminder::find($reminderId);

            if ($reminder && $reminder->reminder_bot_id === $bot->id) {
                $pc = $reminder->payment_settings;
                $currency = $pc['payment_currency'] ?? 'USD';

                $details = "📋 *Subscription Details*\n\n";
                $details .= "👤 Customer: " . ($reminder->telegram_username ? "@{$reminder->telegram_username}" : $reminder->customer_name) . "\n";
                $details .= "📌 Subject: *{$reminder->subject}*\n";
                $details .= "📝 Type: {$reminder->type_label}\n";

                if ($reminder->plan_months) {
                    $details .= "📅 Duration: *{$reminder->plan_months} month(s)*\n";
                }
                if ($reminder->plan_price) {
                    $details .= "💰 Price: *{$currency} " . number_format((float)$reminder->plan_price, 2) . "*\n";
                }
                if ($reminder->expires_at) {
                    $details .= "📅 Expires: *{$reminder->expires_at->format('M d, Y')}*\n";
                    $daysLeft = $reminder->days_until_expiry;
                    if ($daysLeft !== null) {
                        $details .= $daysLeft > 0
                            ? "⏰ Days Left: *{$daysLeft}*\n"
                            : "❌ Expired *" . abs($daysLeft) . " day(s) ago*\n";
                    }
                }
                if ($reminder->is_trial) {
                    $details .= "\n🆓 *Trial Plan* — 7 days free";
                }
                if ($reminder->auto_renew) {
                    $details .= "\n🔄 Auto-renew: *Enabled*";
                }

                Http::post("https://api.telegram.org/bot{$bot->bot_token}/answerCallbackQuery", [
                    'callback_query_id' => $callbackId,
                    'text' => 'Loading details...',
                ]);

                $params = [
                    'chat_id' => $reminder->target_group_chat_id,
                    'text' => $details,
                    'parse_mode' => 'Markdown',
                ];
                if ($reminder->target_thread_id) {
                    $params['message_thread_id'] = (int) $reminder->target_thread_id;
                }
                Http::post("https://api.telegram.org/bot{$bot->bot_token}/sendMessage", $params);
            }
        }

        // support_{reminder_id}
        if (preg_match('/^support_(\d+)$/', $data, $matches)) {
            $reminderId = (int) $matches[1];
            $reminder = Reminder::find($reminderId);

            if ($reminder) {
                $pc = $reminder->payment_settings;
                $supportMsg = "📞 *Contact Support*\n\n";
                if (!empty($pc['support_telegram'])) {
                    $supportMsg .= "✈️ Telegram: @" . ltrim($pc['support_telegram'], '@') . "\n";
                }
                if (!empty($pc['support_email'])) {
                    $supportMsg .= "📧 Email: {$pc['support_email']}\n";
                }
                if (!empty($pc['support_phone'])) {
                    $supportMsg .= "📱 Phone: {$pc['support_phone']}\n";
                }

                Http::post("https://api.telegram.org/bot{$bot->bot_token}/answerCallbackQuery", [
                    'callback_query_id' => $callbackId,
                    'text' => 'Support info sent!',
                ]);

                $params = [
                    'chat_id' => $reminder->target_group_chat_id,
                    'text' => $supportMsg,
                    'parse_mode' => 'Markdown',
                ];
                if ($reminder->target_thread_id) {
                    $params['message_thread_id'] = (int) $reminder->target_thread_id;
                }
                Http::post("https://api.telegram.org/bot{$bot->bot_token}/sendMessage", $params);
            }
        }

        // ★ NEW: call_{reminder_id} — Show phone number (since tel: URLs are not supported)
        if (preg_match('/^call_(\d+)$/', $data, $matches)) {
            $reminderId = (int) $matches[1];
            $reminder = Reminder::find($reminderId);

            if ($reminder && $reminder->reminder_bot_id === $bot->id) {
                $pc = $reminder->payment_settings;
                $phone = $pc['support_phone'] ?? '';

                $callMsg = "📱 *Call Us*\n\n";
                $callMsg .= "📞 Phone: `{$phone}`\n\n";
                $callMsg .= "_Tap the number above to copy it, then dial from your phone._";

                Http::post("https://api.telegram.org/bot{$bot->bot_token}/answerCallbackQuery", [
                    'callback_query_id' => $callbackId,
                    'text' => '📱 Phone number sent!',
                ]);

                $params = [
                    'chat_id' => $reminder->target_group_chat_id,
                    'text' => $callMsg,
                    'parse_mode' => 'Markdown',
                ];
                if ($reminder->target_thread_id) {
                    $params['message_thread_id'] = (int) $reminder->target_thread_id;
                }
                Http::post("https://api.telegram.org/bot{$bot->bot_token}/sendMessage", $params);
            } else {
                Http::post("https://api.telegram.org/bot{$bot->bot_token}/answerCallbackQuery", [
                    'callback_query_id' => $callbackId,
                    'text' => '❌ Reminder not found',
                ]);
            }
        }

        // ★ NEW: email_{reminder_id} — Show email address (since mailto: URLs are not supported)
        if (preg_match('/^email_(\d+)$/', $data, $matches)) {
            $reminderId = (int) $matches[1];
            $reminder = Reminder::find($reminderId);

            if ($reminder && $reminder->reminder_bot_id === $bot->id) {
                $pc = $reminder->payment_settings;
                $email = $pc['support_email'] ?? '';

                $emailMsg = "📧 *Send Email*\n\n";
                $emailMsg .= "📩 Email: `{$email}`\n\n";
                $emailMsg .= "_Tap the email above to copy it._";

                Http::post("https://api.telegram.org/bot{$bot->bot_token}/answerCallbackQuery", [
                    'callback_query_id' => $callbackId,
                    'text' => '📧 Email address sent!',
                ]);

                $params = [
                    'chat_id' => $reminder->target_group_chat_id,
                    'text' => $emailMsg,
                    'parse_mode' => 'Markdown',
                ];
                if ($reminder->target_thread_id) {
                    $params['message_thread_id'] = (int) $reminder->target_thread_id;
                }
                Http::post("https://api.telegram.org/bot{$bot->bot_token}/sendMessage", $params);
            } else {
                Http::post("https://api.telegram.org/bot{$bot->bot_token}/answerCallbackQuery", [
                    'callback_query_id' => $callbackId,
                    'text' => '❌ Reminder not found',
                ]);
            }
        }
    }

    /**
     * Send a reminder message to a group with inline keyboard buttons.
     */
    public function sendReminder(Reminder $reminder, string $triggeredBy = 'system', ?int $userId = null): array
    {
        $bot = $reminder->reminderBot;
        if (!$bot || !$bot->is_active) {
            return ['success' => false, 'message' => 'Bot is inactive or missing'];
        }

        $text = $reminder->buildGroupMessage();

        $params = [
            'chat_id' => $reminder->target_group_chat_id,
            'text' => $text,
            'parse_mode' => 'Markdown',
        ];

        if ($reminder->target_thread_id) {
            $params['message_thread_id'] = (int) $reminder->target_thread_id;
        }

        // Add inline keyboard buttons
        $keyboard = $reminder->buildInlineKeyboard();
        if ($keyboard) {
            $params['reply_markup'] = json_encode($keyboard);
        }

        try {
            $response = Http::post("https://api.telegram.org/bot{$bot->bot_token}/sendMessage", $params);

            $ok = $response->successful() && ($response->json('ok') ?? false);

            ReminderLog::create([
                'reminder_id' => $reminder->id,
                'reminder_bot_id' => $bot->id,
                'action' => $ok ? ($triggeredBy === 'instant' ? 'instant_sent' : 'sent') : 'send_failed',
                'target_chat_id' => $reminder->target_group_chat_id,
                'target_thread_id' => $reminder->target_thread_id,
                'customer_name' => $reminder->customer_name,
                'telegram_username' => $reminder->telegram_username,
                'message_sent' => $text,
                'error_message' => $ok ? null : ($response->json('description') ?? 'Unknown'),
                'triggered_by' => $triggeredBy,
                'triggered_by_user_id' => $userId,
            ]);

            if ($ok) {
                $reminder->update(['last_sent_at' => now()]);

                if ($reminder->expires_at) {
                    $daysLeft = $reminder->days_until_expiry;
                    $daysSent = $reminder->days_sent ?? [];
                    $daysSent[] = ['day' => $daysLeft, 'sent_at' => now()->toIsoString()];
                    $reminder->update(['days_sent' => $daysSent]);
                }
            }

            return [
                'success' => $ok,
                'message' => $ok ? 'Sent successfully' : ($response->json('description') ?? 'Failed'),
            ];
        } catch (\Exception $e) {
            ReminderLog::create([
                'reminder_id' => $reminder->id,
                'reminder_bot_id' => $bot->id,
                'action' => 'send_failed',
                'target_chat_id' => $reminder->target_group_chat_id,
                'target_thread_id' => $reminder->target_thread_id,
                'customer_name' => $reminder->customer_name,
                'telegram_username' => $reminder->telegram_username,
                'error_message' => $e->getMessage(),
                'triggered_by' => $triggeredBy,
                'triggered_by_user_id' => $userId,
            ]);

            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Send payment info with inline buttons.
     */
    public function sendPaymentInfo(Reminder $reminder): array
    {
        $bot = $reminder->reminderBot;
        if (!$bot || !$bot->is_active) {
            return ['success' => false, 'message' => 'Bot is inactive or missing'];
        }

        $text = $reminder->buildPaymentMessage();

        $params = [
            'chat_id' => $reminder->target_group_chat_id,
            'text' => $text,
            'parse_mode' => 'Markdown',
        ];

        if ($reminder->target_thread_id) {
            $params['message_thread_id'] = (int) $reminder->target_thread_id;
        }

        $keyboard = $reminder->buildInlineKeyboard();
        if ($keyboard) {
            $params['reply_markup'] = json_encode($keyboard);
        }

        try {
            $response = Http::post("https://api.telegram.org/bot{$bot->bot_token}/sendMessage", $params);
            $ok = $response->successful() && ($response->json('ok') ?? false);

            ReminderLog::create([
                'reminder_id' => $reminder->id,
                'reminder_bot_id' => $bot->id,
                'action' => $ok ? 'payment_info_sent' : 'send_failed',
                'target_chat_id' => $reminder->target_group_chat_id,
                'target_thread_id' => $reminder->target_thread_id,
                'customer_name' => $reminder->customer_name,
                'telegram_username' => $reminder->telegram_username,
                'message_sent' => $text,
                'error_message' => $ok ? null : ($response->json('description') ?? 'Unknown'),
                'triggered_by' => 'manual',
            ]);

            return ['success' => $ok, 'message' => $ok ? 'Payment info sent' : ($response->json('description') ?? 'Failed')];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Send renewal confirmation to group.
     */
    public function sendRenewalConfirmation(Reminder $reminder): array
    {
        $bot = $reminder->reminderBot;
        if (!$bot || !$bot->is_active) {
            return ['success' => false, 'message' => 'Bot is inactive'];
        }

        $mention = $reminder->telegram_username
            ? '@' . $reminder->telegram_username
            : $reminder->customer_name;

        $months = (int) ($reminder->plan_months ?? 1);

        $msg = "✅ *Subscription Renewed!*\n\n";
        $msg .= "👤 Customer: {$mention}\n";
        $msg .= "📌 Subject: *{$reminder->subject}*\n";
        $msg .= "📅 Renewed for: *{$months} month(s)*\n";
        $msg .= "📅 New Expiry: *{$reminder->expires_at->format('M d, Y')}*\n\n";
        $msg .= "🎉 _Thank you for your continued subscription!_";

        $params = [
            'chat_id' => $reminder->target_group_chat_id,
            'text' => $msg,
            'parse_mode' => 'Markdown',
        ];

        if ($reminder->target_thread_id) {
            $params['message_thread_id'] = (int) $reminder->target_thread_id;
        }

        try {
            $response = Http::post("https://api.telegram.org/bot{$bot->bot_token}/sendMessage", $params);
            return ['success' => $response->successful() && ($response->json('ok') ?? false), 'message' => 'Renewal confirmation sent'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Send trial started notification to group.
     */
    public function sendTrialNotification(Reminder $reminder): array
    {
        $bot = $reminder->reminderBot;
        if (!$bot || !$bot->is_active) {
            return ['success' => false, 'message' => 'Bot is inactive'];
        }

        $mention = $reminder->telegram_username
            ? '@' . $reminder->telegram_username
            : $reminder->customer_name;

        $msg = "🆓 *Free Trial Started!*\n\n";
        $msg .= "👤 Customer: {$mention}\n";
        $msg .= "📌 Subject: *{$reminder->subject}*\n";
        $msg .= "📅 Trial Ends: *{$reminder->trial_ends_at->format('M d, Y')}*\n";
        $msg .= "⏰ Duration: *7 days*\n\n";
        $msg .= "💡 _Your trial will expire in 7 days. Subscribe to continue using our services!_";

        $params = [
            'chat_id' => $reminder->target_group_chat_id,
            'text' => $msg,
            'parse_mode' => 'Markdown',
        ];

        if ($reminder->target_thread_id) {
            $params['message_thread_id'] = (int) $reminder->target_thread_id;
        }

        $keyboard = $reminder->buildInlineKeyboard();
        if ($keyboard) {
            $params['reply_markup'] = json_encode($keyboard);
        }

        try {
            $response = Http::post("https://api.telegram.org/bot{$bot->bot_token}/sendMessage", $params);
            return ['success' => $response->successful() && ($response->json('ok') ?? false), 'message' => 'Trial notification sent'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Send reminder to ALL active reminders for a bot (bulk instant).
     */
    public function sendAllReminders(ReminderBot $bot, ?int $userId = null): array
    {
        $reminders = Reminder::where('reminder_bot_id', $bot->id)->active()->get();
        $sent = 0;
        $failed = 0;

        foreach ($reminders as $reminder) {
            $result = $this->sendReminder($reminder, 'instant', $userId);
            $result['success'] ? $sent++ : $failed++;
            usleep(100000);
        }

        return ['sent' => $sent, 'failed' => $failed, 'total' => $reminders->count()];
    }

    // ─── Webhook Handlers ───

    protected function handleMyChatMember(array $myChatMember, ReminderBot $bot): void
    {
        $chat = $myChatMember['chat'] ?? [];
        $newStatus = $myChatMember['new_chat_member']['status'] ?? '';
        $chatId = (string) ($chat['id'] ?? '');
        $chatType = $chat['type'] ?? 'unknown';
        $chatTitle = $chat['title'] ?? null;
        $isForum = $chat['is_forum'] ?? false;

        if (in_array($newStatus, ['member', 'administrator'])) {
            ReminderDetectedChat::updateOrCreate(
                ['reminder_bot_id' => $bot->id, 'chat_id' => $chatId],
                [
                    'chat_type' => $chatType,
                    'chat_title' => $chatTitle,
                    'username' => $chat['username'] ?? null,
                    'is_forum' => $isForum,
                    'last_seen_at' => now(),
                ]
            );

            if (in_array($chatType, ['group', 'supergroup'])) {
                $existing = ReminderGroup::where('reminder_bot_id', $bot->id)
                    ->where('group_chat_id', $chatId)
                    ->whereNull('message_thread_id')
                    ->first();

                if (!$existing) {
                    ReminderGroup::create([
                        'reminder_bot_id' => $bot->id,
                        'group_name' => $chatTitle ?? 'Group ' . $chatId,
                        'group_chat_id' => $chatId,
                        'is_forum' => $isForum,
                        'group_type' => $chatType,
                        'is_active' => true,
                        'auto_detected' => true,
                        'last_activity_at' => now(),
                    ]);
                }
            }

            Log::info("ReminderBot added to chat: {$chatTitle} ({$chatId})");
        } elseif (in_array($newStatus, ['left', 'kicked'])) {
            ReminderDetectedChat::where('reminder_bot_id', $bot->id)
                ->where('chat_id', $chatId)
                ->delete();
            Log::info("ReminderBot removed from chat: {$chatId}");
        }
    }

    protected function autoDetectGroup(array $chat, ReminderBot $bot, $threadId, $isTopicMessage, $isForum, $forumTopicCreated): void
    {
        $chatId = (string) $chat['id'];
        $chatType = $chat['type'] ?? 'unknown';

        $detectedChat = ReminderDetectedChat::updateOrCreate(
            ['reminder_bot_id' => $bot->id, 'chat_id' => $chatId],
            [
                'chat_type' => $chatType,
                'chat_title' => $chat['title'] ?? null,
                'username' => $chat['username'] ?? null,
                'is_forum' => $isForum,
                'last_seen_at' => now(),
            ]
        );

        $existing = ReminderGroup::where('reminder_bot_id', $bot->id)
            ->where('group_chat_id', $chatId)
            ->whereNull('message_thread_id')
            ->first();

        if (!$existing) {
            ReminderGroup::create([
                'reminder_bot_id' => $bot->id,
                'group_name' => $chat['title'] ?? 'Group ' . $chatId,
                'group_chat_id' => $chatId,
                'is_forum' => $isForum,
                'group_type' => $chatType,
                'is_active' => true,
                'auto_detected' => true,
                'last_activity_at' => now(),
            ]);
        } else {
            $existing->update(['last_activity_at' => now(), 'is_forum' => $isForum]);
        }

        if ($isTopicMessage && $threadId) {
            $topics = $detectedChat->topics ?? [];
            $topicName = $forumTopicCreated['name'] ?? null;

            $topicExists = false;
            foreach ($topics as &$topic) {
                if ($topic['id'] == $threadId) {
                    $topicExists = true;
                    if ($topicName) $topic['name'] = $topicName;
                    $topic['last_seen_at'] = now()->toIsoString();
                    break;
                }
            }
            unset($topic);

            if (!$topicExists) {
                $topics[] = [
                    'id' => $threadId,
                    'name' => $topicName ?? "Topic #{$threadId}",
                    'last_seen_at' => now()->toIsoString(),
                ];
            }
            $detectedChat->update(['topics' => $topics]);

            $existingTopic = ReminderGroup::where('reminder_bot_id', $bot->id)
                ->where('group_chat_id', $chatId)
                ->where('message_thread_id', (string) $threadId)
                ->first();

            if (!$existingTopic) {
                $groupTitle = $chat['title'] ?? 'Group';
                $tName = $topicName ?? "Topic #{$threadId}";

                ReminderGroup::create([
                    'reminder_bot_id' => $bot->id,
                    'group_name' => "{$groupTitle} → {$tName}",
                    'group_chat_id' => $chatId,
                    'message_thread_id' => (string) $threadId,
                    'topic_name' => $tName,
                    'is_forum' => true,
                    'group_type' => $chatType,
                    'is_active' => true,
                    'auto_detected' => true,
                    'last_activity_at' => now(),
                ]);
            }
        }
    }

    protected function autoDetectUser(array $from, ReminderBot $bot): void
    {
        $userId = (string) $from['id'];

        $detected = ReminderDetectedChat::updateOrCreate(
            ['reminder_bot_id' => $bot->id, 'chat_id' => $userId],
            [
                'chat_type' => 'private',
                'username' => $from['username'] ?? null,
                'first_name' => $from['first_name'] ?? null,
                'last_name' => $from['last_name'] ?? null,
                'is_forum' => false,
                'last_seen_at' => now(),
            ]
        );

        $this->fetchProfilePhoto($bot, $userId, $detected);
    }

    protected function fetchProfilePhoto(ReminderBot $bot, string $userId, ReminderDetectedChat $detected): void
    {
        try {
            if ($detected->profile_photo_url && $detected->updated_at && $detected->updated_at->diffInHours(now()) < 24) {
                return;
            }

            $response = Http::get("https://api.telegram.org/bot{$bot->bot_token}/getUserProfilePhotos", [
                'user_id' => $userId,
                'limit' => 1,
            ]);

            if (!$response->successful()) return;

            $result = $response->json('result') ?? [];
            $totalCount = $result['total_count'] ?? 0;
            $photos = $result['photos'] ?? [];

            if ($totalCount > 0 && !empty($photos)) {
                $photoSizes = $photos[0];
                $photoSize = $photoSizes[min(1, count($photoSizes) - 1)] ?? $photoSizes[0];
                $fileId = $photoSize['file_id'] ?? null;

                if (!$fileId) return;
                if ($detected->profile_photo_file_id === $fileId) {
                    $detected->touch();
                    return;
                }

                $fileResponse = Http::get("https://api.telegram.org/bot{$bot->bot_token}/getFile", ['file_id' => $fileId]);
                $filePath = $fileResponse->json('result.file_path');

                if ($filePath) {
                    $photoUrl = "https://api.telegram.org/file/bot{$bot->bot_token}/{$filePath}";
                    $contents = @file_get_contents($photoUrl);

                    if ($contents) {
                        if ($detected->profile_photo_url && Storage::disk('public')->exists($detected->profile_photo_url)) {
                            Storage::disk('public')->delete($detected->profile_photo_url);
                        }

                        $filename = "reminder_avatars/{$userId}_" . time() . '.jpg';
                        Storage::disk('public')->put($filename, $contents);

                        $detected->update([
                            'profile_photo_url' => $filename,
                            'profile_photo_file_id' => $fileId,
                        ]);
                    }
                }
            }
        } catch (\Exception $e) {
            Log::warning("ReminderBot: Failed to fetch profile photo for {$userId}: " . $e->getMessage());
        }
    }

    protected function handleGetIdCommand(array $message, ReminderBot $bot, $threadId, $isForum): void
    {
        $chat = $message['chat'] ?? [];
        $from = $message['from'] ?? [];

        $info = "📋 *Reminder Bot — ID Info*\n\n";
        $info .= "👤 *Your User ID:* `{$from['id']}`\n";
        if (!empty($from['username'])) {
            $info .= "👤 *Username:* @{$from['username']}\n";
        }
        $info .= "💬 *Chat ID:* `{$chat['id']}`\n";
        $info .= "📝 *Chat Type:* `{$chat['type']}`\n";
        if (!empty($chat['title'])) {
            $info .= "📌 *Chat Title:* {$chat['title']}\n";
        }
        if ($isForum) {
            $info .= "🏷️ *Forum Group:* Yes\n";
        }
        if ($threadId) {
            $info .= "🧵 *Topic/Thread ID:* `{$threadId}`\n";
        }

        $params = [
            'chat_id' => $chat['id'],
            'text' => $info,
            'parse_mode' => 'Markdown',
        ];
        if ($threadId) {
            $params['message_thread_id'] = (int) $threadId;
        }

        Http::post("https://api.telegram.org/bot{$bot->bot_token}/sendMessage", $params);
    }
}
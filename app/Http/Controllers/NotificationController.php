<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\NotificationSetting;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * API: Get notifications for the bell dropdown.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $notifications = NotificationService::forUser($user, 30);
        $unreadCount = NotificationService::unreadCount($user);

        return response()->json([
            'notifications' => $notifications->map(function ($n) {
                return [
                    'id'         => $n->id,
                    'type'       => $n->type,
                    'type_label' => $n->type_label,
                    'type_color' => $n->type_color,
                    'icon_svg'   => $n->icon_svg,
                    'title'      => $n->title,
                    'body'       => $n->body,
                    'action_url' => $n->action_url,
                    'is_read'    => $n->is_read,
                    'time_ago'   => $n->created_at->diffForHumans(),
                    'created_at' => $n->created_at->toISOString(),
                ];
            }),
            'unread_count' => $unreadCount,
        ]);
    }

    /**
     * API: Get unread count only.
     */
    public function unreadCount(Request $request)
    {
        return response()->json([
            'count' => NotificationService::unreadCount($request->user()),
        ]);
    }

    /**
     * API: Mark a single notification as read.
     */
    public function markRead(Request $request, AppNotification $notification)
    {
        $notification->markAsRead();
        return response()->json(['success' => true]);
    }

    /**
     * API: Mark all as read.
     */
    public function markAllRead(Request $request)
    {
        $count = NotificationService::markAllRead($request->user());
        return response()->json(['success' => true, 'marked' => $count]);
    }

    /**
     * API: Clear all notifications.
     */
    public function clearAll(Request $request)
    {
        $count = NotificationService::clearAll($request->user());
        return response()->json(['success' => true, 'deleted' => $count]);
    }

    /**
     * API: Clear notifications by type.
     */
    public function clearByType(Request $request, string $type)
    {
        $count = NotificationService::clearByType($request->user(), $type);
        return response()->json(['success' => true, 'deleted' => $count]);
    }

    /**
     * Update notification settings (sidebar toggles).
     */
    public function updateSettings(Request $request)
    {
        $user = $request->user();

        if (!$user->company_id) {
            return response()->json(['error' => 'No company assigned'], 422);
        }

        $settings = NotificationSetting::forCompany($user->company_id);

        $settings->update([
            'notifications_enabled'  => $request->boolean('notifications_enabled', $settings->notifications_enabled),
            'smtp_notifications'     => $request->boolean('smtp_notifications', $settings->smtp_notifications),
            'schedule_notifications' => $request->boolean('schedule_notifications', $settings->schedule_notifications),
            'reminder_notifications' => $request->boolean('reminder_notifications', $settings->reminder_notifications),
            'ai_bot_notifications'   => $request->boolean('ai_bot_notifications', $settings->ai_bot_notifications),
        ]);

        return response()->json(['success' => true, 'settings' => $settings->fresh()]);
    }

    /**
     * Get notification settings.
     */
    public function getSettings(Request $request)
    {
        $user = $request->user();

        if (!$user->company_id) {
            return response()->json([
                'notifications_enabled'  => true,
                'smtp_notifications'     => true,
                'schedule_notifications' => true,
                'reminder_notifications' => true,
                'ai_bot_notifications'   => false,
            ]);
        }

        $settings = NotificationSetting::forCompany($user->company_id);

        return response()->json($settings);
    }
}
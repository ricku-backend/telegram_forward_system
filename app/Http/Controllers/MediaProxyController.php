<?php

namespace App\Http\Controllers;

use App\Models\ForwardLog;
use App\Models\TelegramBot;
use Telegram\Bot\Api;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MediaProxyController extends Controller
{
    /**
     * Proxy media from Telegram Bot API to the browser.
     * Route: /media/{log}/{type?}
     *   type = 'full' (default) or 'thumb'
     */
    public function show(ForwardLog $log, string $type = 'full')
    {
        $user = auth()->user();
        $botIds = $user->accessibleBotIds();

        if (!in_array($log->telegram_bot_id, $botIds)) {
            abort(403, 'Unauthorized');
        }

        $fileId = $type === 'thumb' && $log->media_thumbnail_file_id
            ? $log->media_thumbnail_file_id
            : $log->media_file_id;

        if (!$fileId) {
            abort(404, 'No media available');
        }

        $bot = TelegramBot::findOrFail($log->telegram_bot_id);

        try {
            $telegram = new Api($bot->bot_token);
            $file = $telegram->getFile(['file_id' => $fileId]);
            $filePath = $file->get('file_path');

            if (!$filePath) {
                abort(404, 'File not found on Telegram');
            }

            $url = "https://api.telegram.org/file/bot{$bot->bot_token}/{$filePath}";

            // Stream from Telegram to browser
            $context = stream_context_create([
                'http' => ['timeout' => 15],
                'ssl' => ['verify_peer' => false],
            ]);

            $contents = @file_get_contents($url, false, $context);

            if ($contents === false) {
                abort(502, 'Failed to fetch file from Telegram');
            }

            // Determine content type
            $mimeType = $log->media_mime_type ?? 'application/octet-stream';
            if ($type === 'thumb') {
                $mimeType = 'image/jpeg'; // Telegram thumbnails are always JPEG
            }

            // Cache for 1 hour (Telegram file links expire after ~1h, but the file_id is permanent)
            return response($contents, 200, [
                'Content-Type' => $mimeType,
                'Content-Length' => strlen($contents),
                'Cache-Control' => 'public, max-age=3600',
                'Content-Disposition' => 'inline',
            ]);

        } catch (\Exception $e) {
            Log::error("Media proxy failed for log {$log->id}: " . $e->getMessage());
            abort(502, 'Failed to load media');
        }
    }
}
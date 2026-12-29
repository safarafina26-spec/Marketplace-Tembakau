<?php

namespace App\Services;

use App\Models\AppNotification;

class NotificationService
{
    public function send(int $userId, string $type, string $title, string $message, ?string $actionUrl = null): AppNotification
    {
        return AppNotification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'action_url' => $actionUrl,
        ]);
    }
}

<?php

namespace App\Support;

use Illuminate\Support\Facades\Notification;
use Throwable;

class Notifier
{
    /**
     * Send a notification, but never let a mail problem (wrong SMTP password,
     * no internet...) break the page the user is on. Errors go to the log.
     */
    public static function send($users, $notification): void
    {
        try {
            Notification::send($users, $notification);
        } catch (Throwable $e) {
            report($e);
        }
    }
}

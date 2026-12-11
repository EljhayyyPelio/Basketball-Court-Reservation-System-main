<?php

namespace App\Notifications;

use App\Models\Gym;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class GymAlert extends Notification
{
    public function __construct(
        public Gym $gym,
        public string $title,
        public string $line,
        public string $url,
        public string $actionText = 'Open',
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject($this->title)
            ->view('emails.alert', [
                'name' => $notifiable->name,
                'line' => $this->line,
                'details' => [
                    'Covered court' => $this->gym->name,
                    'Address' => $this->gym->address,
                ],
                'url' => $this->url,
                'actionText' => $this->actionText,
            ]);
    }
}

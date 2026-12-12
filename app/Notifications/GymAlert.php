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
        return ['mail', 'database'];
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
                    'Barangay' => $this->gym->barangay ?? 'Not set',
                ],
                'url' => $this->url,
                'actionText' => $this->actionText,
            ]);
    }

    public function toArray(object $notifiable): array
    {
        $parts = parse_url($this->url);
        $path = ($parts['path'] ?? '/') . (isset($parts['query']) ? '?' . $parts['query'] : '');

        return [
            'title' => $this->title,
            'message' => $this->line,
            'url' => $path,
            'icon' => 'building',
        ];
    }
}

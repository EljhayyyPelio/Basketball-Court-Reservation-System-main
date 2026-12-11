<?php

namespace App\Notifications;

use App\Models\Reservation;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReservationAlert extends Notification
{
    public function __construct(
        public Reservation $reservation,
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
        $r = $this->reservation->loadMissing('court.gym', 'user');

        // A plain HTML view is used on purpose: Laravel's default markdown emails
        // run a slow CSS-inlining step that can time out on slow machines.
        return (new MailMessage)
            ->subject($this->title)
            ->view('emails.alert', [
                'name' => $notifiable->name,
                'line' => $this->line,
                'details' => [
                    'Covered court' => $r->court->gym->name,
                    'Court' => $r->court->name,
                    'Date' => $r->date->format('M d, Y'),
                    'Time' => $r->time_range,
                    'Total' => '₱' . number_format($r->total_price, 2),
                    'Payment' => $r->payment_label . ' (' . $r->payment_status . ')',
                ],
                'url' => $this->url,
                'actionText' => $this->actionText,
            ]);
    }
}

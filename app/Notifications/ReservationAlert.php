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

    /** Sent by email and also saved so it shows in the bell icon inside the system. */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $r = $this->reservation->loadMissing('court.gym', 'user');

        $details = [
            'Covered court' => $r->court->gym->name,
            'Court' => $r->court->name,
            'Date' => $r->date->format('M d, Y'),
            'Time' => $r->time_range,
            'Total' => '₱' . number_format($r->total_price, 2),
            'Payment' => $r->payment_label . ' (' . $r->payment_status . ')',
        ];
        if ($r->status === Reservation::APPROVED) {
            $details = ['Receipt no.' => $r->receipt_number] + $details;
        }

        // A plain HTML view is used on purpose: Laravel's default markdown emails
        // run a slow CSS-inlining step that can time out on slow machines.
        return (new MailMessage)
            ->subject($this->title)
            ->view('emails.alert', [
                'name' => $notifiable->name,
                'line' => $this->line,
                'details' => $details,
                'url' => $this->url,
                'actionText' => $this->actionText,
            ]);
    }

    public function toArray(object $notifiable): array
    {
        $t = strtolower($this->title);
        $icon = match (true) {
            str_contains($t, 'approved') => 'patch-check-fill',
            str_contains($t, 'rejected'), str_contains($t, 'cancelled') => 'x-circle-fill',
            str_contains($t, 'new reservation') => 'calendar-plus',
            str_contains($t, 'payment'), str_contains($t, 'gcash') => 'cash-coin',
            str_contains($t, 'received') => 'check2-circle',
            default => 'bell',
        };

        // Store only the path so the link still works if the site moves to another address.
        $parts = parse_url($this->url);
        $path = ($parts['path'] ?? '/') . (isset($parts['query']) ? '?' . $parts['query'] : '');

        return [
            'title' => $this->title,
            'message' => $this->line,
            'url' => $path,
            'icon' => $icon,
            'reservation_id' => $this->reservation->id,
        ];
    }
}

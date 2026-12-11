<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    public const PENDING = 'pending';
    public const APPROVED = 'approved';
    public const REJECTED = 'rejected';
    public const CANCELLED = 'cancelled';

    public const CASH = 'cash';
    public const GCASH = 'gcash';

    public const UNPAID = 'unpaid';
    public const PAID = 'paid';

    protected $fillable = [
        'user_id', 'court_id', 'date', 'start_time', 'end_time',
        'total_price', 'status', 'notes',
        'payment_method', 'payment_status', 'payment_reference', 'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'total_price' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function court(): BelongsTo
    {
        return $this->belongsTo(Court::class);
    }

    /** Reservations that currently block a time slot. */
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('status', [self::PENDING, self::APPROVED]);
    }

    /** Reservations on a court/date that overlap the given time range (H:i). */
    public function scopeOverlapping(Builder $query, int $courtId, string $date, string $start, string $end): Builder
    {
        return $query->active()
            ->where('court_id', $courtId)
            ->whereDate('date', $date)
            ->where('start_time', '<', $end . ':00')
            ->where('end_time', '>', $start . ':00');
    }

    public function getTimeRangeAttribute(): string
    {
        return substr($this->start_time, 0, 5) . ' - ' . substr($this->end_time, 0, 5);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            self::APPROVED => 'success',
            self::PENDING => 'warning',
            self::REJECTED => 'danger',
            default => 'secondary',
        };
    }

    public function getPaymentLabelAttribute(): string
    {
        return $this->payment_method === self::GCASH ? 'GCash' : 'Cash';
    }

    public function getIsPaidAttribute(): bool
    {
        return $this->payment_status === self::PAID;
    }
}

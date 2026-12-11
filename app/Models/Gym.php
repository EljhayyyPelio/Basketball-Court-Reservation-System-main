<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Gym extends Model
{
    public const PENDING = 'pending';
    public const APPROVED = 'approved';
    public const SUSPENDED = 'suspended';

    protected $fillable = [
        'name', 'address', 'contact_number', 'gcash_number', 'gcash_name',
        'description', 'photo_path', 'opening_time', 'closing_time', 'status',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function courts(): HasMany
    {
        return $this->hasMany(Court::class);
    }

    public function reservations(): HasManyThrough
    {
        return $this->hasManyThrough(Reservation::class, Court::class);
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', self::APPROVED);
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo_path ? asset('storage/' . $this->photo_path) : null;
    }

    public function getAcceptsGcashAttribute(): bool
    {
        return ! empty($this->gcash_number);
    }

    public function getIsApprovedAttribute(): bool
    {
        return $this->status === self::APPROVED;
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            self::APPROVED => 'success',
            self::PENDING => 'warning',
            default => 'danger',
        };
    }
}

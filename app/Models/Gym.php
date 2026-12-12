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
        'name', 'address', 'barangay', 'latitude', 'longitude', 'contact_number', 'gcash_number', 'gcash_name',
        'description', 'photo_path', 'opening_time', 'closing_time', 'status',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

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

    /** What Google Maps searches for: exact coordinates if the owner set them, otherwise the address. */
    public function getMapQueryAttribute(): string
    {
        if ($this->latitude !== null && $this->longitude !== null) {
            return $this->latitude . ',' . $this->longitude;
        }

        return implode(', ', array_filter([$this->address, $this->barangay, \App\Support\TaclobanBarangays::CITY]));
    }

    public function getMapEmbedUrlAttribute(): string
    {
        return 'https://maps.google.com/maps?q=' . urlencode($this->map_query) . '&z=16&output=embed';
    }

    public function getMapDirectionsUrlAttribute(): string
    {
        return 'https://www.google.com/maps/dir/?api=1&destination=' . urlencode($this->map_query);
    }

    public function getMapOpenUrlAttribute(): string
    {
        return 'https://www.google.com/maps/search/?api=1&query=' . urlencode($this->map_query);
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

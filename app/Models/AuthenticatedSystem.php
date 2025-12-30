<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class AuthenticatedSystem extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'user_id',
        'name',
        'api_token',
        'description',
        'expires_at',
        'is_active',
        'allowed_types',
        'rate_limit',
        'last_used_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
        'allowed_types' => 'array',
        'last_used_at' => 'datetime',
    ];

    protected $hidden = [
        'api_token', // Hide token from JSON serialization by default
    ];

    /**
     * Boot the model
     */
    protected static function booted(): void
    {
        static::creating(function (AuthenticatedSystem $system) {
            if (!$system->api_token) {
                // Generate a secure API token
                $system->api_token = 'ums_' . Str::random(64);
            }
        });
    }

    /**
     * Get the user that owns this system
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all UUIDs created by this system
     */
    public function uuids()
    {
        return $this->hasMany(UuidManagement::class, 'authenticated_system_id');
    }

    /**
     * Get all API logs for this system
     */
    public function apiLogs()
    {
        return $this->hasMany(ApiLog::class);
    }

    /**
     * Check if the system is currently valid (active and not expired)
     */
    public function isValid(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->expires_at && $this->expires_at->isPast()) {
            return false;
        }

        return true;
    }

    /**
     * Check if the system can generate a specific type of UUID
     */
    public function canGenerateType(string $type): bool
    {
        if (empty($this->allowed_types)) {
            return true; // No restrictions
        }

        return in_array($type, $this->allowed_types);
    }

    /**
     * Update last used timestamp
     */
    public function markAsUsed(): void
    {
        $this->update(['last_used_at' => now()]);
    }
}

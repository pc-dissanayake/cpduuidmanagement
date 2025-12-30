<?php

namespace App\Models;

use App\Http\Controllers\UuidController;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Boot the model
     */
    protected static function booted(): void
    {
        static::creating(function (User $user) {
            if (!$user->uuid) {
                // Create UUID management record and get the UUID
                $uuidRecord = UuidController::createUserUuid();
                $user->uuid = $uuidRecord->id;
            }
        });
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the authenticated systems managed by this user
     */
    public function authenticatedSystems()
    {
        return $this->hasMany(AuthenticatedSystem::class);
    }
}

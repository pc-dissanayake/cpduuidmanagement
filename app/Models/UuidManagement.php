<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UuidManagement extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $table = 'uuid_management';

    protected $fillable = [
        'id_without_hyphen',
        'name',
        'type',
        'full_id',
        'full_id_without_hyphen',
        'locked',
        'payload',
        'authenticated_system_id',
    ];

    protected $casts = [
        'locked' => 'boolean',
        'payload' => 'array',
    ];

    /**
     * Get the authenticated system that created this UUID
     */
    public function authenticatedSystem()
    {
        return $this->belongsTo(AuthenticatedSystem::class);
    }

    protected static function booted(): void
    {
        static::creating(function (UuidManagement $model) {
            if (!$model->id) {
                $model->id = (string) \Illuminate\Support\Str::uuid();
            }

            $cleanUuid = str_replace('-', '', $model->id);
            $model->id_without_hyphen = $cleanUuid;
            
            $prefix = $model->type ?: 'sys';
            $model->full_id = $prefix . '-' . $model->id;
            $model->full_id_without_hyphen = $prefix . '-' . $cleanUuid;
        });
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\UuidManagement;
use Illuminate\Support\Str;

class UuidController extends Controller
{
    /**
     * Create a new UUID record
     *
     * @param string $type The type of UUID (usr, sys, pro, org, ins, acr, prv, evn, vrf)
     * @param bool $locked Whether the UUID should be locked
     * @return UuidManagement
     */
    public static function create(string $type, bool $locked = false): UuidManagement
    {
        // Generate UUID using Ramsey UUID
        $uuid = \Ramsey\Uuid\Uuid::uuid4()->toString();
        
        // Calculate derived fields
        $cleanUuid = str_replace('-', '', $uuid);
        $prefix = $type ?: 'sys';
        $fullId = $prefix . '-' . $uuid;
        $fullIdWithoutHyphen = $prefix . '-' . $cleanUuid;
        
        return UuidManagement::create([
            'id' => $uuid,
            'id_without_hyphen' => $cleanUuid,
            'type' => $type,
            'full_id' => $fullId,
            'full_id_without_hyphen' => $fullIdWithoutHyphen,
            'locked' => $locked,
        ]);
    }

    /**
     * Create a UUID for a user
     *
     * @return UuidManagement
     */
    public static function createUserUuid(): UuidManagement
    {
        return self::create('usr', true);
    }

    /**
     * Create a UUID for a system entity
     *
     * @return UuidManagement
     */
    public static function createSystemUuid(): UuidManagement
    {
        return self::create('sys', false);
    }

    /**
     * Create a UUID for a professional body
     *
     * @return UuidManagement
     */
    public static function createProfessionalBodyUuid(): UuidManagement
    {
        return self::create('pro', false);
    }

    /**
     * Create a UUID for an organization
     *
     * @return UuidManagement
     */
    public static function createOrganizationUuid(): UuidManagement
    {
        return self::create('org', false);
    }

    /**
     * Create a UUID for an institution
     *
     * @return UuidManagement
     */
    public static function createInstitutionUuid(): UuidManagement
    {
        return self::create('ins', false);
    }

    /**
     * Create a UUID for an accreditation body
     *
     * @return UuidManagement
     */
    public static function createAccreditationBodyUuid(): UuidManagement
    {
        return self::create('acr', false);
    }

    /**
     * Create a UUID for a CPD provider
     *
     * @return UuidManagement
     */
    public static function createCpdProviderUuid(): UuidManagement
    {
        return self::create('prv', false);
    }

    /**
     * Create a UUID for a CPD event
     *
     * @return UuidManagement
     */
    public static function createCpdEventUuid(): UuidManagement
    {
        return self::create('evn', false);
    }

    /**
     * Create a UUID for verification
     *
     * @return UuidManagement
     */
    public static function createVerificationUuid(): UuidManagement
    {
        return self::create('vrf', false);
    }

    /**
     * Get UUID details by ID
     *
     * @param string $uuid
     * @return UuidManagement|null
     */
    public static function getUuid(string $uuid): ?UuidManagement
    {
        return UuidManagement::find($uuid);
    }

    /**
     * Check if a UUID exists
     *
     * @param string $uuid
     * @return bool
     */
    public static function exists(string $uuid): bool
    {
        return UuidManagement::where('id', $uuid)->exists();
    }

    /**
     * Lock a UUID
     *
     * @param string $uuid
     * @return bool
     */
    public static function lock(string $uuid): bool
    {
        $uuidRecord = UuidManagement::find($uuid);
        
        if (!$uuidRecord) {
            return false;
        }

        $uuidRecord->locked = true;
        return $uuidRecord->save();
    }

    /**
     * Unlock a UUID (if not system-protected)
     *
     * @param string $uuid
     * @return bool
     */
    public static function unlock(string $uuid): bool
    {
        $uuidRecord = UuidManagement::find($uuid);
        
        if (!$uuidRecord) {
            return false;
        }

        // Don't allow unlocking user UUIDs
        if ($uuidRecord->type === 'usr') {
            return false;
        }

        $uuidRecord->locked = false;
        return $uuidRecord->save();
    }
}

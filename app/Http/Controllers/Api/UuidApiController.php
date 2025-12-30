<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\UuidController;
use App\Models\AuthenticatedSystem;
use App\Models\UuidManagement;
use Illuminate\Http\Request;

class UuidApiController extends Controller
{
    /**
     * Generate a new UUID
     *
     * POST /api/v1/uuid/generate
     */
    public function generate(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:usr,sys,pro,org,ins,acr,prv,evn,vrf',
            'locked' => 'boolean',
            'payload' => 'nullable|array',
        ]);

        // Get the authenticated system from request
        $system = $request->attributes->get('authenticated_system');

        // Check if system can generate this type
        if (!$system->canGenerateType($validated['type'])) {
            return response()->json([
                'success' => false,
                'message' => "You are not authorized to generate UUIDs of type '{$validated['type']}'",
            ], 403);
        }

        // Generate UUID
        $uuid = UuidController::create(
            $validated['type'],
            $validated['locked'] ?? false
        );

        // Add payload and system reference
        $uuid->payload = $validated['payload'] ?? null;
        $uuid->authenticated_system_id = $system->id;
        $uuid->save();

        // Mark system as used
        $system->markAsUsed();

        return response()->json([
            'success' => true,
            'data' => [
                'uuid' => $uuid->id,
                'id_without_hyphen' => $uuid->id_without_hyphen,
                'full_id' => $uuid->full_id,
                'full_id_without_hyphen' => $uuid->full_id_without_hyphen,
                'type' => $uuid->type,
                'locked' => $uuid->locked,
                'payload' => $uuid->payload,
                'created_at' => $uuid->created_at,
            ],
        ], 201);
    }

    /**
     * Get UUID details
     *
     * GET /api/v1/uuid/{uuid}
     */
    public function show(string $uuid)
    {
        $record = UuidManagement::find($uuid);

        if (!$record) {
            return response()->json([
                'success' => false,
                'message' => 'UUID not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $record,
        ]);
    }

    /**
     * Check if UUID exists
     *
     * GET /api/v1/uuid/{uuid}/exists
     */
    public function exists(string $uuid)
    {
        $exists = UuidController::exists($uuid);

        return response()->json([
            'success' => true,
            'exists' => $exists,
        ]);
    }

    /**
     * List UUIDs created by this system
     *
     * GET /api/v1/uuids
     */
    public function index(Request $request)
    {
        $system = $request->attributes->get('authenticated_system');

        $query = UuidManagement::where('authenticated_system_id', $system->id);

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        if ($request->has('locked')) {
            $query->where('locked', $request->boolean('locked'));
        }

        $uuids = $query->latest()->paginate(50);

        return response()->json([
            'success' => true,
            'data' => $uuids,
        ]);
    }
}

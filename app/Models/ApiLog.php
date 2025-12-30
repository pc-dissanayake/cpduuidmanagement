<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApiLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'authenticated_system_id',
        'public_response_id',
        'endpoint',
        'method',
        'request_data',
        'request_headers',
        'ip_address',
        'response_status',
        'response_data',
        'uuid_generated',
        'execution_time_ms',
    ];

    protected $casts = [
        'request_data' => 'array',
        'request_headers' => 'array',
        'response_data' => 'array',
    ];

    /**
     * Get the authenticated system that made this request
     */
    public function authenticatedSystem()
    {
        return $this->belongsTo(AuthenticatedSystem::class);
    }

    /**
     * Create a log entry
     */
    public static function logRequest(
        ?AuthenticatedSystem $system,
        string $endpoint,
        string $method,
        ?array $requestData,
        ?array $headers,
        ?string $ipAddress,
        ?int $responseStatus = null,
        ?array $responseData = null,
        ?string $uuidGenerated = null,
        ?int $executionTimeMs = null,
        ?string $publicResponseId = null
    ): self {
        // Sanitize headers - remove sensitive data
        $sanitizedHeaders = self::sanitizeHeaders($headers ?? []);

        return self::create([
            'authenticated_system_id' => $system?->id,
            'endpoint' => $endpoint,
            'method' => $method,
            'request_data' => $requestData,
            'request_headers' => $sanitizedHeaders,
            'ip_address' => $ipAddress,
            'response_status' => $responseStatus,
            'response_data' => $responseData,
            'uuid_generated' => $uuidGenerated,
            'execution_time_ms' => $executionTimeMs,
            'public_response_id' => $publicResponseId ?? bin2hex(random_bytes(24)),
        ]);
    }

    /**
     * Sanitize headers to remove sensitive information
     */
    protected static function sanitizeHeaders(array $headers): array
    {
        $sanitized = $headers;

        // Remove authorization token
        if (isset($sanitized['authorization'])) {
            $sanitized['authorization'] = 'Bearer ***';
        }

        // Remove other sensitive headers
        $sensitiveKeys = ['cookie', 'x-csrf-token', 'Authorization'];
        foreach ($sensitiveKeys as $key) {
            if (isset($sanitized[$key])) {
                $sanitized[$key] = '***';
            }
        }

        return $sanitized;
    }
}

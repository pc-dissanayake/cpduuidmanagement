<?php

namespace App\Http\Middleware;

use App\Models\ApiLog;
use App\Models\AuthenticatedSystem;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateSystem
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $startTime = microtime(true);
        $token = $request->bearerToken();
        $system = null;

        if (!$token) {
            $this->logRequest($request, null, 401, ['error' => 'Token required'], $startTime);
            
            return response()->json([
                'success' => false,
                'message' => 'API token required. Please provide a valid Bearer token.',
            ], 401);
        }

        // Find system by API token
        $system = AuthenticatedSystem::where('api_token', $token)->first();

        if (!$system) {
            $this->logRequest($request, null, 401, ['error' => 'Invalid token'], $startTime);
            
            return response()->json([
                'success' => false,
                'message' => 'Invalid API token.',
            ], 401);
        }

        // Check if system is valid (active and not expired)
        if (!$system->isValid()) {
            $errorMessage = $system->is_active ? 'API token has expired.' : 'System access has been disabled.';
            $this->logRequest($request, $system, 403, ['error' => $errorMessage], $startTime);
            
            return response()->json([
                'success' => false,
                'message' => $errorMessage,
            ], 403);
        }

        // Store the authenticated system in the request for use in controllers
        $request->attributes->set('authenticated_system', $system);
        $request->attributes->set('request_start_time', $startTime);

        // Process the request
        $response = $next($request);

        // Log successful request
        $this->logRequest(
            $request, 
            $system, 
            $response->getStatusCode(),
            json_decode($response->getContent(), true),
            $startTime
        );

        return $response;
    }

    /**
     * Log the API request
     */
    protected function logRequest(
        Request $request,
        ?AuthenticatedSystem $system,
        int $responseStatus,
        ?array $responseData,
        float $startTime
    ): void {
        $executionTime = round((microtime(true) - $startTime) * 1000); // Convert to milliseconds

        // Extract UUID if generated
        $uuidGenerated = null;
        if ($responseData && isset($responseData['data']['uuid'])) {
            $uuidGenerated = $responseData['data']['uuid'];
        }

        ApiLog::logRequest(
            system: $system,
            endpoint: $request->path(),
            method: $request->method(),
            requestData: $request->except(['password', 'token']), // Exclude sensitive fields
            headers: $request->headers->all(),
            ipAddress: $request->ip(),
            responseStatus: $responseStatus,
            responseData: $responseData,
            uuidGenerated: $uuidGenerated,
            executionTimeMs: $executionTime
        );
    }
}

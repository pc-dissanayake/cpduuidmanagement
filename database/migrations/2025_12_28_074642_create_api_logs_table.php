<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('api_logs', function (Blueprint $table) {
            $table->id();
            $table->char('public_response_id', 48)->unique();
            $table->uuid('authenticated_system_id')->nullable();
            $table->foreign('authenticated_system_id')->references('id')->on('authenticated_systems')->onDelete('set null');
            $table->string('endpoint'); // API endpoint called
            $table->string('method'); // HTTP method (GET, POST, etc.)
            $table->json('request_data')->nullable(); // Request body/parameters
            $table->json('request_headers')->nullable(); // Request headers (sanitized)
            $table->string('ip_address', 45)->nullable(); // Client IP
            $table->integer('response_status')->nullable(); // HTTP response status
            $table->json('response_data')->nullable(); // Response body (optional)
            $table->string('uuid_generated')->nullable(); // UUID if one was generated
            $table->integer('execution_time_ms')->nullable(); // Request duration in milliseconds
            $table->timestamps();
            
            $table->index('authenticated_system_id');
            $table->index('endpoint');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_logs');
    }
};

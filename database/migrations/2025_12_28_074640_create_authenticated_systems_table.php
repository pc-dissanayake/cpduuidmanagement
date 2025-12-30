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
        Schema::create('authenticated_systems', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // Owner/manager of this system
            $table->string('name'); // System name (e.g., "Inventory Management System")
            $table->string('api_token')->unique(); // API authentication token
            $table->text('description')->nullable(); // System description
            $table->timestamp('expires_at')->nullable(); // Token expiration date
            $table->boolean('is_active')->default(true); // Enable/disable system access
            $table->json('allowed_types')->nullable(); // Allowed UUID types (e.g., ['usr', 'org'])
            $table->integer('rate_limit')->default(60); // Requests per minute
            $table->timestamp('last_used_at')->nullable(); // Last API access timestamp
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('api_token');
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('authenticated_systems');
    }
};

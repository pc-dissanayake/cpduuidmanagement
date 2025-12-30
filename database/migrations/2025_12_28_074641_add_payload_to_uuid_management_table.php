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
        Schema::table('uuid_management', function (Blueprint $table) {
            $table->json('payload')->nullable()->after('locked'); // JSON payload for additional metadata
            $table->uuid('authenticated_system_id')->nullable()->after('payload');
            $table->foreign('authenticated_system_id')->references('id')->on('authenticated_systems')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('uuid_management', function (Blueprint $table) {
            $table->dropForeign(['authenticated_system_id']);
            $table->dropColumn('payload');
            $table->dropColumn('authenticated_system_id');
        });
    }
};

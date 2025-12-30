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
        Schema::create('uuid_management', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->char('id_without_hyphen',32)->unique();  # 32char
            $table->char('type'); # usr- user , sys- system , pro - professional body  , org - organization , ins - institution , acr - accreditation body , prv - cpd provider, evn -cpd event, vrf - verification
            $table->char('full_id',40)->unique(); # 3char + dash + 32char + 4dashes
            $table->char('full_id_without_hyphen',36)->unique(); # 3char + dash + 32char 
            $table->boolean('locked')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('uuid_management');
    }
};

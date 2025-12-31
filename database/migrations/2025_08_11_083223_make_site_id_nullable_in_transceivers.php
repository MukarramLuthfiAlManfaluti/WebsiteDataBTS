<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Current Date and Time (UTC): 2025-08-11 08:21:29
     * Current User's Login: MukarramLuthfiAlManfaluti
     */
    public function up(): void
    {
        Schema::table('transceivers', function (Blueprint $table) {
            // Make site_id nullable
            $table->string('site_id', 100)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transceivers', function (Blueprint $table) {
            // Revert back to NOT NULL
            $table->string('site_id', 100)->nullable(false)->change();
        });
    }
};
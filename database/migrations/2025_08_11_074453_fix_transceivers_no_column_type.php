<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Current Date and Time (UTC): 2025-08-11 07:39:39
     * Current User's Login: MukarramLuthfiAlManfaluti
     */
    public function up(): void
    {
        Schema::table('transceivers', function (Blueprint $table) {
            // Change 'no' column from integer to string
            $table->string('no', 100)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transceivers', function (Blueprint $table) {
            // Revert back to integer if needed
            $table->integer('no')->change();
        });
    }
};
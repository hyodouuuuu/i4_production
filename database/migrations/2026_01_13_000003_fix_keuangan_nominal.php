<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Change nominal_bayar from integer to string to support text like "25 USD..."
        DB::statement('ALTER TABLE keuangan MODIFY nominal_bayar VARCHAR(255) NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to integer (might fail if data contains strings, but this is rollback)
        // We accept that risk or make it text. Assuming int for rollback.
        try {
            DB::statement('ALTER TABLE keuangan MODIFY nominal_bayar INT NULL');
        } catch (\Exception $e) {
            // Ignore error if data prevents conversion
        }
    }
};

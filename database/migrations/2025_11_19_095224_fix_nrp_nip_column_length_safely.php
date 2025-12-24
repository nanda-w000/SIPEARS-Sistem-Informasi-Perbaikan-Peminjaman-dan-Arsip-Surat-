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
        // Use raw SQL to safely modify columns without data truncation
        try {
            DB::statement('ALTER TABLE users MODIFY COLUMN nrp VARCHAR(25) NULL');
            DB::statement('ALTER TABLE users MODIFY COLUMN nip VARCHAR(25) NULL');
        } catch (\Exception $e) {
            // If columns don't exist or other error, continue
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to original length
        try {
            DB::statement('ALTER TABLE users MODIFY COLUMN nrp VARCHAR(20) NULL');
            DB::statement('ALTER TABLE users MODIFY COLUMN nip VARCHAR(20) NULL');
        } catch (\Exception $e) {
            // If columns don't exist or other error, continue
        }
    }
};

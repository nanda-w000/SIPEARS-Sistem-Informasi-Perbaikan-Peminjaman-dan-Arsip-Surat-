<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('work_units', function (Blueprint $table) {
            if (Schema::hasColumn('work_units', 'code')) {
                $table->dropColumn('code');
            }
        });
    }

    public function down(): void
    {
        Schema::table('work_units', function (Blueprint $table) {
            if (!Schema::hasColumn('work_units', 'code')) {
                $table->string('code', 50)->unique()->after('id');
            }
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Tambahkan kolom nrp dan pangkat, set sebagai nullable
            $table->string('nrp', 25)->unique()->nullable()->after('name');
            $table->string('pangkat')->nullable()->after('nrp');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Hapus kolom saat rollback
            $table->dropColumn(['nrp', 'pangkat']);
        });
    }
};

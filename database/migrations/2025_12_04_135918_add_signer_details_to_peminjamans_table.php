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
        Schema::table('peminjamans', function (Blueprint $table) {
            // Yang Meminjamkan details
            $table->string('yang_meminjamkan_nama')->nullable()->after('mengetahui');
            $table->string('yang_meminjamkan_pangkat')->nullable()->after('yang_meminjamkan_nama');
            $table->string('yang_meminjamkan_nrp')->nullable()->after('yang_meminjamkan_pangkat');
            
            // Mengetahui details
            $table->string('mengetahui_nama')->nullable()->after('yang_meminjamkan_nrp');
            $table->string('mengetahui_pangkat')->nullable()->after('mengetahui_nama');
            $table->string('mengetahui_nrp')->nullable()->after('mengetahui_pangkat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            $table->dropColumn([
                'yang_meminjamkan_nama',
                'yang_meminjamkan_pangkat',
                'yang_meminjamkan_nrp',
                'mengetahui_nama',
                'mengetahui_pangkat',
                'mengetahui_nrp',
            ]);
        });
    }
};

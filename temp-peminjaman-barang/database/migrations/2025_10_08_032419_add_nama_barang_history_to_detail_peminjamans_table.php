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
        Schema::table('detail_peminjamans', function (Blueprint $table) {
            // Tambahkan kolom baru untuk menyimpan nama barang pada saat itu
            $table->string('nama_barang_history')->after('barang_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('detail_peminjamans', function (Blueprint $table) {
            $table->dropColumn('nama_barang_history');
        });
    }
};

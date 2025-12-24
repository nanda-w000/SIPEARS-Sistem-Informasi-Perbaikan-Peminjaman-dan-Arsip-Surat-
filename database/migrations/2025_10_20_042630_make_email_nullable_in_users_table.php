<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Mengizinkan kolom email untuk bernilai NULL
            $table->string('email')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Mengembalikan aturan (tidak bisa NULL) jika di-rollback
            // Membutuhkan nilai default jika ada data yang sudah NULL
            $table->string('email')->nullable(false)->change();
        });
    }
};
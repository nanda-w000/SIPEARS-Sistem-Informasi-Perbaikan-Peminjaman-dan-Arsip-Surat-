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
        Schema::table('mail_classifications', function (Blueprint $table) {
            // Tambah kolom access_level dengan default 'public'
            // public = semua user bisa lihat (seperti B)
            // restricted = hanya admin dan co-admin (seperti R)
            // confidential = hanya admin (seperti SR)
            $table->enum('access_level', ['public', 'restricted', 'confidential'])
                  ->default('public')
                  ->after('is_default');
        });

        // Update data yang sudah ada berdasarkan kode klasifikasi
        DB::table('mail_classifications')->where('code', 'B')->update(['access_level' => 'public']);
        DB::table('mail_classifications')->where('code', 'R')->update(['access_level' => 'restricted']);
        DB::table('mail_classifications')->where('code', 'SR')->update(['access_level' => 'confidential']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mail_classifications', function (Blueprint $table) {
            $table->dropColumn('access_level');
        });
    }
};

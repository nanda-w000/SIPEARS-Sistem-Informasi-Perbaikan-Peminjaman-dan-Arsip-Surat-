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
        // 1. Update semua data yang confidential menjadi restricted
        DB::table('mail_classifications')
            ->where('access_level', 'confidential')
            ->update(['access_level' => 'restricted']);

        // 2. Ubah enum untuk menghapus opsi confidential
        // Karena Laravel tidak support alter enum secara native, kita gunakan raw SQL
        DB::statement("ALTER TABLE mail_classifications MODIFY COLUMN access_level ENUM('public', 'restricted') NOT NULL DEFAULT 'public'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Kembalikan enum ke 3 opsi
        DB::statement("ALTER TABLE mail_classifications MODIFY COLUMN access_level ENUM('public', 'restricted', 'confidential') NOT NULL DEFAULT 'public'");
        
        // Note: Data yang sudah diubah dari confidential ke restricted tidak akan dikembalikan
        // karena kita tidak bisa tahu mana yang aslinya confidential
    }
};

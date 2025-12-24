<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Hapus foreign key constraints dulu
        Schema::table('mails', function (Blueprint $table) {
            $table->dropForeign(['classification_id']);
            $table->dropForeign(['letter_type_id']);
        });

        // Ubah column menjadi nullable dan tambahkan kembali foreign keys
        Schema::table('mails', function (Blueprint $table) {
            $table->foreignId('classification_id')->nullable()->change()->constrained('mail_classifications');
            $table->foreignId('letter_type_id')->nullable()->change()->constrained('letter_types');
        });

        // Tambahkan kolom untuk menyimpan nama asli klasifikasi/jenis yang dihapus
        Schema::table('mails', function (Blueprint $table) {
            $table->string('deleted_classification_name')->nullable()->after('classification_id');
            $table->string('deleted_letter_type_name')->nullable()->after('letter_type_id');
        });
    }

    public function down(): void
    {
        // Hapus foreign key constraints
        Schema::table('mails', function (Blueprint $table) {
            $table->dropForeign(['classification_id']);
            $table->dropForeign(['letter_type_id']);
        });

        // Kembalikan ke NOT NULL dan tambahkan kembali foreign keys
        Schema::table('mails', function (Blueprint $table) {
            $table->foreignId('classification_id')->nullable(false)->change()->constrained('mail_classifications');
            $table->foreignId('letter_type_id')->nullable(false)->change()->constrained('letter_types');
        });

        // Hapus kolom deleted names
        Schema::table('mails', function (Blueprint $table) {
            $table->dropColumn(['deleted_classification_name', 'deleted_letter_type_name']);
        });
    }
};

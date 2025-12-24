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
            // Tambahkan kolom setelah kolom 'status'
            $table->boolean('user_confirmed_return')->default(false)->after('status');
            $table->boolean('admin_confirmed_return')->default(false)->after('user_confirmed_return');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            $table->dropColumn(['user_confirmed_return', 'admin_confirmed_return']);
        });
    }
};

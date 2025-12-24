<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mails', function (Blueprint $table) {
            $table->boolean('target_all_work_units')->default(true)->after('work_unit_id');
        });

        Schema::create('mail_work_unit', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mail_id')->constrained('mails')->onDelete('cascade');
            $table->foreignId('work_unit_id')->constrained('work_units')->onDelete('cascade');
            $table->timestamps();
            $table->unique(['mail_id', 'work_unit_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mail_work_unit');

        Schema::table('mails', function (Blueprint $table) {
            $table->dropColumn('target_all_work_units');
        });
    }
};

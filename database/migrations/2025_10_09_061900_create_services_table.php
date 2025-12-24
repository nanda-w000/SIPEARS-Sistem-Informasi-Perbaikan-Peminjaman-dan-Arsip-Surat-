<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('item_name');
            $table->string('registration_number')->index();
            $table->text('description_damage')->nullable();
            $table->string('damage_photo_path')->nullable();
            $table->text('description_repair')->nullable();
            $table->string('repaired_photo_path')->nullable();
            $table->enum('status', ['repairing', 'repaired'])->default('repairing');
            $table->timestamp('started_at')->useCurrent();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};

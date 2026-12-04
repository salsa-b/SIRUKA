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
        Schema::create('room_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->string('hari', 12);
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('mata_kuliah')->nullable();
            $table->string('kegiatan')->nullable();
            $table->timestamps();

            $table->unique(['room_id', 'hari', 'jam_mulai']);
            $table->index(['hari', 'jam_mulai', 'jam_selesai']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_schedules');
    }
};

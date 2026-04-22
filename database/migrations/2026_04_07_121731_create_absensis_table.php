<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('absensis', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();

        $table->string('hari');
        $table->date('tanggal');
        $table->string('asal_sekolah');
        $table->string('departemen');
        $table->string('lama_pkl')->nullable();
        $table->string('lokasi');
        $table->string('email');

        $table->time('jam_datang')->nullable();
        $table->enum('status_datang',['hadir','telat','izin','sakit']);

        $table->time('jam_pulang')->nullable();
        $table->enum('status_pulang',['hadir','telat','izin','sakit'])->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};

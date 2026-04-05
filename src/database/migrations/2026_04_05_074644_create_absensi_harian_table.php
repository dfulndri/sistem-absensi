<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('absensi_harian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->cascadeOnDelete();
            $table->foreignId('input_by')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal');
            $table->enum('status', ['hadir', 'sakit', 'izin', 'alpa', 'terlambat'])->default('hadir');
            $table->time('checkin_time')->nullable();
            $table->time('checkout_time')->nullable();
            $table->text('keterangan')->nullable();
            $table->boolean('is_locked')->default(false);
            $table->timestamps();

            // Satu siswa hanya bisa punya 1 record per tanggal per kelas
            $table->unique(['siswa_id', 'tanggal', 'kelas_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi_harian');
    }
};

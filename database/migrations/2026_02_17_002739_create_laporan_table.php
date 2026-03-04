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
        Schema::create('laporans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');
            $table->string('nama_pelapor');
            $table->string('fakultas_pelapor')->nullable();
            $table->string('jurusan_pelapor')->nullable();
            $table->string('nama_pelaku');
            $table->enum('status_pelaku', ['mahasiswa', 'dosen', 'staff', 'satpam', 'cleaning service', 'orang luar']);
            $table->string('jenis_laporan');
            $table->text('deskripsi');
            $table->string('bukti_file')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};

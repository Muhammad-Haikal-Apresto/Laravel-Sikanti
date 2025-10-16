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
        Schema::create('kegiatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // Tahap 1
            $table->string('nama_kegiatan');
            $table->date('tanggal_kegiatan');
            $table->string('ketua_kegiatan');
            $table->string('tempat_kegiatan');
            $table->string('kklp');
            $table->string('proposal')->nullable();
            $table->string('kerangka_acuan_kerja')->nullable();
            $table->string('rencana_anggaran_biaya')->nullable();
            // Tahap 2
            $table->string('dokumen_pendukung')->nullable();
            // Tahap 3
            $table->string('materi')->nullable();
            $table->string('daftar_hadir')->nullable();
            $table->string('notula')->nullable();
            $table->string('dokumentasi')->nullable();
            // Tahap 4
            $table->string('laporan_akhir')->nullable();
            $table->string('status_global')->default('draf');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kegiatan');
    }
};

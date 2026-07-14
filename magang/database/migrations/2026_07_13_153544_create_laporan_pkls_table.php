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
        Schema::create('laporan_pkls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained()->cascadeOnDelete();
            $table->foreignId('pengajuan_pkl_id')->constrained()->cascadeOnDelete();
            $table->string('judul');
            $table->string('file_path');
            $table->enum('status', ['diajukan', 'revisi', 'disetujui'])->default('diajukan');
            $table->text('catatan_dosen')->nullable();
            $table->integer('versi')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_pkls');
    }
};

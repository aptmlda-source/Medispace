<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_kunjungan', function (Blueprint $table): void {
            $table->id('id_laporan');
            $table->foreignId('id_petugas')->nullable()->constrained('petugas', 'id_petugas')->nullOnDelete();
            $table->date('periode_mulai');
            $table->date('periode_selesai');
            $table->unsignedInteger('total_kunjungan')->default(0);
            $table->unsignedInteger('total_siswa_terlayani')->default(0);
            $table->unsignedInteger('total_diberi_obat')->default(0);
            $table->unsignedInteger('total_tidak_diberi_obat')->default(0);
            $table->timestamps();

            $table->index(['id_petugas', 'periode_mulai', 'periode_selesai'], 'laporan_kunjungan_periode_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_kunjungan');
    }
};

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
        Schema::create('detail_pemeriksaan', function (Blueprint $table) {
            $table->id('id_detail');
            $table->unsignedBigInteger('id_kunjungan');
            $table->decimal('suhu_tubuh', 4, 2);
            $table->string('tekanan_darah');
            $table->text('kondisi_siswa');
            $table->text('tindakan');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->foreign('id_kunjungan')
                ->references('id_kunjungan')
                ->on('kunjungan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_pemeriksaan');
    }
};

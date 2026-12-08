<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('obat_masuk', function (Blueprint $table) {
            $table->id('id_obat_masuk');
            $table->unsignedBigInteger('id_petugas');
            $table->unsignedBigInteger('id_obat');
            $table->date('tanggal_masuk');
            $table->integer('jumlah');
            $table->string('sumber_obat');
            $table->text('deskripsi')->nullable();
            $table->timestamps();

            $table->foreign('id_obat')
                ->references('id_obat')
                ->on('obat')
                ->onDelete('cascade');

            $table->foreign('id_petugas')
                ->references('id_petugas')
                ->on('petugas')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('obat_masuk');
    }
};

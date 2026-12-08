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
        Schema::create('obat_diberikan', function (Blueprint $table) {
            $table->id('id_obat_diberikan');
            $table->unsignedBigInteger('id_kunjungan');
            $table->unsignedBigInteger('id_obat');
            $table->integer('jumlah');
            $table->string('aturan_pemberian');

            $table->foreign('id_kunjungan')
                ->references('id_kunjungan')
                ->on('kunjungan')
                ->onDelete('cascade');

            $table->foreign('id_obat')
                ->references('id_obat')
                ->on('obat')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('obat_diberikan');
    }
};

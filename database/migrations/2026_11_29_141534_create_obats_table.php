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
        Schema::create('obat', function (Blueprint $table) {
            $table->id('id_obat');
            $table->string('nama_obat');
            $table->unsignedBigInteger('id_kategori');
            $table->string('satuan');
            $table->integer('stok_obat');
            $table->integer('stok_minimum');
            $table->date('expired_date');
            $table->text('deskripsi')->nullable();

            $table->foreign('id_kategori')
                ->references('id_kategori')
                ->on('kategori_obat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('obat');
    }
};

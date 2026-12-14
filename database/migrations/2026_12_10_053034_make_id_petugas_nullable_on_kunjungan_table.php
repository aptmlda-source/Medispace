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
        Schema::table('kunjungan', function (Blueprint $table): void {
            $table->dropForeign(['id_petugas']);
        });

        Schema::table('kunjungan', function (Blueprint $table): void {
            $table->unsignedBigInteger('id_petugas')->nullable()->change();
            $table->foreign('id_petugas')
                ->references('id_petugas')
                ->on('petugas')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kunjungan', function (Blueprint $table): void {
            $table->dropForeign(['id_petugas']);
        });

        Schema::table('kunjungan', function (Blueprint $table): void {
            $table->unsignedBigInteger('id_petugas')->nullable(false)->change();
            $table->foreign('id_petugas')
                ->references('id_petugas')
                ->on('petugas');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kunjungan', function (Blueprint $table): void {
            $table->enum('status_obat', ['diberi', 'tidak_diberi'])
                ->default('tidak_diberi')
                ->after('keluhan');
        });

        DB::table('kunjungan')
            ->whereIn('id_kunjungan', DB::table('obat_diberikan')->select('id_kunjungan'))
            ->update(['status_obat' => 'diberi']);
    }

    public function down(): void
    {
        Schema::table('kunjungan', function (Blueprint $table): void {
            $table->dropColumn('status_obat');
        });
    }
};

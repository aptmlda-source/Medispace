<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('obat_diberikan', function (Blueprint $table) {
            $table->string('aturan_pemberian')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('obat_diberikan')->whereNull('aturan_pemberian')->update(['aturan_pemberian' => '']);

        Schema::table('obat_diberikan', function (Blueprint $table) {
            $table->string('aturan_pemberian')->nullable(false)->change();
        });
    }
};

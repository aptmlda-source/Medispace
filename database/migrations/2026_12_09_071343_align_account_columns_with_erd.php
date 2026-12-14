<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('petugas')->whereNull('user_id')->orderBy('id_petugas')->each(function (object $petugas): void {
            $userId = DB::table('users')->where('username', $petugas->username)->value('id');

            if ($userId === null) {
                $userId = DB::table('users')->insertGetId([
                    'name' => $petugas->nama_petugas,
                    'username' => $petugas->username,
                    'password' => $petugas->password,
                    'role' => $petugas->role,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                DB::table('users')->where('id', $userId)->update(['role' => $petugas->role]);
            }

            DB::table('petugas')->where('id_petugas', $petugas->id_petugas)->update(['user_id' => $userId]);
        });

        DB::table('obat_diberikan')->whereNull('aturan_pemberian')->update(['aturan_pemberian' => '']);

        Schema::table('siswa', function (Blueprint $table): void {
            $table->dropColumn(['role', 'password']);
        });

        Schema::table('petugas', function (Blueprint $table): void {
            $table->dropUnique(['username']);
        });

        Schema::table('petugas', function (Blueprint $table): void {
            $table->dropColumn(['username', 'password', 'role']);
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->enum('role', ['admin', 'petugas', 'siswa'])->default('siswa')->change();
        });

        Schema::table('obat_diberikan', function (Blueprint $table): void {
            $table->string('aturan_pemberian')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('role', 20)->default('siswa')->change();
        });

        Schema::table('siswa', function (Blueprint $table): void {
            $table->enum('role', ['siswa'])->default('siswa');
            $table->string('password')->nullable();
        });

        Schema::table('petugas', function (Blueprint $table): void {
            $table->string('username')->nullable()->unique();
            $table->string('password')->nullable();
            $table->enum('role', ['admin', 'petugas'])->default('petugas');
        });

        DB::table('petugas')->orderBy('id_petugas')->each(function (object $petugas): void {
            $user = DB::table('users')->where('id', $petugas->user_id)->first();

            if ($user !== null) {
                DB::table('petugas')->where('id_petugas', $petugas->id_petugas)->update([
                    'username' => $user->username,
                    'password' => $user->password,
                    'role' => $user->role,
                ]);
            }
        });

        DB::table('siswa')->whereNull('password')->update(['password' => '']);

        Schema::table('obat_diberikan', function (Blueprint $table): void {
            $table->string('aturan_pemberian')->nullable()->change();
        });
    }
};

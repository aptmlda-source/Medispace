<?php

namespace Database\Seeders;

use App\Models\DetailPemeriksaan;
use App\Models\KategoriObat;
use App\Models\Kelas;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\ObatDiberikan;
use App\Models\ObatMasuk;
use App\Models\Petugas;
use App\Models\Rayon;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Admin, Petugas, dan Siswa
        $adminUser = User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin UKS',
                'email' => 'admin@medispace.test',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $adminPetugas = Petugas::updateOrCreate(
            ['username' => 'admin'],
            [
                'user_id' => $adminUser->id,
                'nama_petugas' => 'Admin UKS',
                'password' => $adminUser->password,
                'role' => 'admin',
            ]
        );

        $petugasUser = User::updateOrCreate(
            ['username' => 'petugas'],
            [
                'name' => 'Petugas UKS',
                'email' => 'petugas@medispace.test',
                'password' => Hash::make('password'),
                'role' => 'petugas',
            ]
        );

        $petugasUks = Petugas::updateOrCreate(
            ['username' => 'petugas'],
            [
                'user_id' => $petugasUser->id,
                'nama_petugas' => 'Petugas UKS',
                'password' => $petugasUser->password,
                'role' => 'petugas',
            ]
        );

        $siswaUser = User::updateOrCreate(
            ['username' => 'siswa'],
            [
                'name' => 'Alya Putri',
                'email' => 'siswa@medispace.test',
                'password' => Hash::make('password'),
                'role' => 'siswa',
            ]
        );

        // 2. Data Rayon
        $rayon1 = Rayon::firstOrCreate(['nama_rayon' => 'Wikrama 1']);
        $rayon2 = Rayon::firstOrCreate(['nama_rayon' => 'Cibedug 1']);
        $rayon3 = Rayon::firstOrCreate(['nama_rayon' => 'Tajur 1']);

        // 3. Data Kelas
        $kelas1 = Kelas::firstOrCreate(['nama_kelas' => 'XI PPLG 1']);
        $kelas2 = Kelas::firstOrCreate(['nama_kelas' => 'XI TJKT 1']);
        $kelas3 = Kelas::firstOrCreate(['nama_kelas' => 'X DKV 1']);

        // 4. Data Siswa
        $siswa1 = Siswa::updateOrCreate(
            ['nis' => '12309001'],
            [
                'user_id' => $siswaUser->id,
                'nama_siswa' => 'Alya Putri',
                'jenis_kelamin' => 'P',
                'tanggal_lahir' => '2009-05-14',
                'id_kelas' => $kelas1->id_kelas,
                'id_rayon' => $rayon1->id_rayon,
                'role' => 'siswa',
                'password' => Hash::make('12309001'),
            ]
        );

        $siswa2 = Siswa::firstOrCreate(
            ['nis' => '12309002'],
            [
                'nama_siswa' => 'Bima Pratama',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '2009-08-22',
                'id_kelas' => $kelas2->id_kelas,
                'id_rayon' => $rayon2->id_rayon,
                'role' => 'siswa',
                'password' => Hash::make('12309002'),
            ]
        );

        Siswa::firstOrCreate(
            ['nis' => '12309003'],
            [
                'nama_siswa' => 'Citra Lestari',
                'jenis_kelamin' => 'P',
                'tanggal_lahir' => '2010-01-10',
                'id_kelas' => $kelas3->id_kelas,
                'id_rayon' => $rayon3->id_rayon,
                'role' => 'siswa',
                'password' => Hash::make('12309003'),
            ]
        );

        // 5. Kategori Obat
        $katAnalgesik = KategoriObat::firstOrCreate(
            ['nama_kategori' => 'Analgesik'],
            ['deskripsi' => 'Obat pereda nyeri dan penurun demam.']
        );

        $katAntiseptik = KategoriObat::firstOrCreate(
            ['nama_kategori' => 'Antiseptik'],
            ['deskripsi' => 'Cairan atau salep pembersih luka luar.']
        );

        $katVitamin = KategoriObat::firstOrCreate(
            ['nama_kategori' => 'Vitamin'],
            ['deskripsi' => 'Suplemen daya tahan tubuh siswa.']
        );

        // 6. Data Obat
        $paracetamol = Obat::firstOrCreate(
            ['nama_obat' => 'Paracetamol 500mg'],
            [
                'id_kategori' => $katAnalgesik->id_kategori,
                'satuan' => 'Tablet',
                'stok_obat' => 45,
                'stok_minimum' => 10,
                'expired_date' => '2027-12-31',
                'deskripsi' => 'Penurun demam dan sakit kepala.',
            ]
        );

        $betadine = Obat::firstOrCreate(
            ['nama_obat' => 'Betadine Solution 30ml'],
            [
                'id_kategori' => $katAntiseptik->id_kategori,
                'satuan' => 'Botol',
                'stok_obat' => 5,
                'stok_minimum' => 8,
                'expired_date' => '2027-08-15',
                'deskripsi' => 'Antiseptik luka luar.',
            ]
        );

        Obat::firstOrCreate(
            ['nama_obat' => 'Vitamin C 500mg'],
            [
                'id_kategori' => $katVitamin->id_kategori,
                'satuan' => 'Tablet',
                'stok_obat' => 60,
                'stok_minimum' => 15,
                'expired_date' => '2028-03-01',
                'deskripsi' => 'Menjaga imunitas siswa.',
            ]
        );

        // 7. Contoh Obat Masuk, Kunjungan, Pemeriksaan, dan Obat Diberikan
        if (ObatMasuk::count() === 0) {
            ObatMasuk::create([
                'id_obat' => $paracetamol->id_obat,
                'id_petugas' => $adminPetugas->id_petugas,
                'jumlah' => 20,
                'sumber_obat' => 'Dinas Kesehatan Kota Bogor',
                'deskripsi' => 'Pengadaan rutin semester ganjil.',
                'tanggal_masuk' => now()->toDateString(),
            ]);
        }

        if (Kunjungan::count() === 0) {
            $kunjungan1 = Kunjungan::create([
                'id_siswa' => $siswa1->id_siswa,
                'id_petugas' => $petugasUks->id_petugas,
                'tanggal_kunjungan' => now()->toDateString(),
                'waktu_kunjungan' => '09:15:00',
                'keluhan' => 'Pusing dan badan terasa hangat setelah upacara.',
            ]);

            DetailPemeriksaan::create([
                'id_kunjungan' => $kunjungan1->id_kunjungan,
                'suhu_tubuh' => 37.80,
                'tekanan_darah' => '110/70',
                'kondisi_siswa' => 'Lemah, suhu sedikit meningkat.',
                'tindakan' => 'Istirahat di ruang UKS dan pemberian paracetamol.',
                'catatan' => 'Disarankan banyak minum air putih.',
            ]);

            ObatDiberikan::create([
                'id_kunjungan' => $kunjungan1->id_kunjungan,
                'id_obat' => $paracetamol->id_obat,
                'jumlah' => 1,
                'aturan_pemberian' => '1 tablet setelah makan',
            ]);

            Kunjungan::create([
                'id_siswa' => $siswa2->id_siswa,
                'id_petugas' => $petugasUks->id_petugas,
                'tanggal_kunjungan' => now()->toDateString(),
                'waktu_kunjungan' => '10:30:00',
                'keluhan' => 'Luka gores di lutut saat pelajaran olahraga.',
            ]);

            // Pastikan stok Betadine tetap contoh stok menipis
            $betadine->refresh();
        }
    }
}

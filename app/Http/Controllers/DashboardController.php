<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Petugas;
use App\Models\Rayon;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $firstName = explode(' ', trim($user->name))[0];
        $salam = $this->salamWaktu();

        if ($user->role === 'siswa') {
            $siswa = Siswa::with(['kelas', 'rayon'])
                ->where('user_id', $user->id)
                ->orWhere('nis', $user->username)
                ->orWhere('nama_siswa', $user->name)
                ->first();

            $riwayatKunjungan = $siswa
                ? Kunjungan::select(['id_kunjungan', 'id_siswa', 'id_petugas', 'tanggal_kunjungan', 'waktu_kunjungan', 'keluhan'])->with(['petugas', 'detailPemeriksaan', 'daftarObat'])
                    ->where('id_siswa', $siswa->id_siswa)
                    ->latest('tanggal_kunjungan')
                    ->latest('waktu_kunjungan')
                    ->get()
                : collect();

            $kunjunganTerakhir = $riwayatKunjungan->first();

            return view('dashboard.siswa', compact(
                'user',
                'firstName',
                'salam',
                'siswa',
                'riwayatKunjungan',
                'kunjunganTerakhir'
            ));
        }

        $today = now()->toDateString();

        $totalSiswa = Siswa::count();
        $totalKelas = Kelas::count();
        $totalRayon = Rayon::count();
        $totalPetugas = Petugas::count();

        $kunjunganHariIni = Kunjungan::whereDate('tanggal_kunjungan', $today)->count();

        $kunjunganBulanIni = Kunjungan::whereMonth('tanggal_kunjungan', now()->month)
            ->whereYear('tanggal_kunjungan', now()->year)
            ->count();

        $obatMenipis = Obat::with('kategori')
            ->whereColumn('stok_obat', '<=', 'stok_minimum')
            ->orderBy('stok_obat')
            ->get();

        $kunjunganTerbaru = Kunjungan::select(['id_kunjungan', 'id_siswa', 'id_petugas', 'tanggal_kunjungan', 'waktu_kunjungan', 'keluhan'])->with(['siswa.kelas', 'petugas'])
            ->latest('tanggal_kunjungan')
            ->latest('waktu_kunjungan')
            ->limit(5)
            ->get();

        $viewName = $user->role === 'admin' ? 'dashboard.admin' : 'dashboard.petugas';

        return view($viewName, compact(
            'user',
            'firstName',
            'salam',
            'totalSiswa',
            'totalKelas',
            'totalRayon',
            'totalPetugas',
            'kunjunganHariIni',
            'kunjunganBulanIni',
            'obatMenipis',
            'kunjunganTerbaru'
        ));
    }

    private function salamWaktu(): string
    {
        $jam = now()->hour;

        if ($jam < 11) {
            return 'Selamat pagi';
        }
        if ($jam < 15) {
            return 'Selamat siang';
        }
        if ($jam < 18) {
            return 'Selamat sore';
        }

        return 'Selamat malam';
    }
}

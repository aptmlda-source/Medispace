<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SiswaPortalController extends Controller
{
    public function riwayat(): View
    {
        $user = Auth::user();
        $siswa = Siswa::with(['kelas', 'rayon'])
            ->where('user_id', $user->id)
            ->orWhere('nis', $user->username)
            ->orWhere('nama_siswa', $user->name)
            ->first();

        $riwayat = $siswa
            ? Kunjungan::select(['id_kunjungan', 'id_siswa', 'id_petugas', 'tanggal_kunjungan', 'waktu_kunjungan', 'keluhan'])->with(['petugas', 'detailPemeriksaan', 'daftarObat'])
                ->where('id_siswa', $siswa->id_siswa)
                ->latest('tanggal_kunjungan')
                ->latest('waktu_kunjungan')
                ->get()
            : collect();

        return view('siswa_portal.riwayat', compact('user', 'siswa', 'riwayat'));
    }

    public function bmi(): View
    {
        return view('siswa_portal.bmi');
    }

    public function makan(): View
    {
        return view('siswa_portal.makan');
    }
}

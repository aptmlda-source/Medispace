<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SiswaPortalController extends Controller
{
    public function riwayat(): View
    {
        $user = Auth::user();
        $siswa = Siswa::findForUser($user);

        $riwayat = $siswa
            ? Kunjungan::select(['id_kunjungan', 'id_siswa', 'id_petugas', 'tanggal_kunjungan', 'waktu_kunjungan', 'keluhan'])
                ->with(['petugas', 'detailPemeriksaan', 'daftarObat'])
                ->where('id_siswa', $siswa->id_siswa)
                ->latest('tanggal_kunjungan')
                ->latest('waktu_kunjungan')
                ->latest('id_kunjungan')
                ->get()
            : collect();

        return view('siswa_portal.riwayat', compact('user', 'siswa', 'riwayat'));
    }

    public function storeKunjungan(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $siswa = Siswa::findForUser($user);

        if (! $siswa) {
            return back()
                ->withErrors(['siswa' => 'Akun Anda belum terhubung dengan data siswa. Silakan hubungi petugas atau admin UKS.'])
                ->withInput();
        }

        $validated = $request->validate([
            'tanggal_kunjungan' => ['required', 'date'],
            'waktu_kunjungan' => ['required', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
            'keluhan' => ['required', 'string', 'min:3', 'max:1000'],
        ], [
            'tanggal_kunjungan.required' => 'Tanggal kunjungan wajib diisi.',
            'tanggal_kunjungan.date' => 'Format tanggal kunjungan tidak valid.',
            'waktu_kunjungan.required' => 'Waktu kunjungan wajib diisi.',
            'waktu_kunjungan.regex' => 'Format waktu kunjungan tidak valid.',
            'keluhan.required' => 'Keluhan wajib diisi.',
            'keluhan.min' => 'Keluhan minimal 3 karakter.',
            'keluhan.max' => 'Keluhan maksimal 1000 karakter.',
        ]);

        DB::transaction(function () use ($siswa, $validated): void {
            Kunjungan::create([
                'id_siswa' => $siswa->id_siswa,
                'id_petugas' => null,
                'tanggal_kunjungan' => $validated['tanggal_kunjungan'],
                'waktu_kunjungan' => $validated['waktu_kunjungan'],
                'keluhan' => $validated['keluhan'],
            ]);
        });

        return redirect()->route('ruang_siswa.riwayat')
            ->with('success', 'Kunjungan UKS berhasil didaftarkan dan terhubung dengan akun Anda.');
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

<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Petugas;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KunjunganController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $sort = 'tanggal_kunjungan';
        $direction = $request->input('direction') === 'asc' ? 'asc' : 'desc';

        $kunjungan = Kunjungan::select(['id_kunjungan', 'id_siswa', 'id_petugas', 'tanggal_kunjungan', 'waktu_kunjungan', 'keluhan', 'status_obat'])
            ->with(['siswa.kelas', 'petugas', 'detailPemeriksaan', 'daftarObat'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('keluhan', 'like', "%{$search}%")
                    ->orWhereHas('siswa', fn ($siswaQuery) => $siswaQuery->where('nama_siswa', 'like', "%{$search}%")->orWhere('nis', 'like', "%{$search}%"));
            })
            ->orderBy($sort, $direction)
            ->orderBy('waktu_kunjungan', $direction)
            ->orderBy('id_kunjungan', $direction)
            ->get();

        return view('kunjungan.index', compact('kunjungan', 'search', 'sort', 'direction'));
    }

    public function show(string $id): View
    {
        $kunjungan = Kunjungan::select(['id_kunjungan', 'id_siswa', 'id_petugas', 'tanggal_kunjungan', 'waktu_kunjungan', 'keluhan'])
            ->with(['siswa.kelas', 'siswa.rayon', 'petugas', 'detailPemeriksaan', 'daftarObat'])
            ->findOrFail($id);
        $obats = Obat::with('kategori')->orderBy('nama_obat')->get();

        return view('kunjungan.show', compact('kunjungan', 'obats'));
    }

    public function edit(string $id): View
    {
        $kunjungan = Kunjungan::select(['id_kunjungan', 'id_siswa', 'id_petugas', 'tanggal_kunjungan', 'waktu_kunjungan', 'keluhan'])->findOrFail($id);
        $siswa = Siswa::with('kelas')->orderBy('nama_siswa')->get();
        $petugas = Petugas::orderBy('nama_petugas')->get();

        return view('kunjungan.edit', compact('kunjungan', 'siswa', 'petugas'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $kunjungan = Kunjungan::select(['id_kunjungan', 'id_siswa', 'id_petugas', 'tanggal_kunjungan', 'waktu_kunjungan', 'keluhan'])->findOrFail($id);
        $data = $request->validate([
            'id_siswa' => ['required', 'exists:siswa,id_siswa'],
            'id_petugas' => ['nullable', 'exists:petugas,id_petugas'],
            'tanggal_kunjungan' => ['required', 'date'],
            'waktu_kunjungan' => ['required', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
            'keluhan' => ['required', 'string'],
        ], [
            'id_siswa.required' => 'Siswa wajib dipilih.',
            'tanggal_kunjungan.required' => 'Tanggal kunjungan wajib diisi.',
            'waktu_kunjungan.required' => 'Waktu kunjungan wajib diisi.',
            'waktu_kunjungan.regex' => 'Format waktu kunjungan tidak valid.',
            'keluhan.required' => 'Keluhan wajib diisi.',
        ]);
        $data['id_petugas'] = $data['id_petugas'] ?: null;

        $kunjungan->update($data);

        return redirect()->route('kunjungan.index')
            ->with('success', 'Data kunjungan berhasil diperbarui');
    }

    public function destroy(string $id): RedirectResponse
    {
        $kunjungan = Kunjungan::select(['id_kunjungan', 'id_siswa', 'id_petugas', 'tanggal_kunjungan', 'waktu_kunjungan', 'keluhan'])->findOrFail($id);

        DB::transaction(function () use ($kunjungan): void {
            $obatDiberikanList = $kunjungan->obatDiberikan()->get();
            foreach ($obatDiberikanList as $pemberian) {
                $obat = Obat::where('id_obat', $pemberian->id_obat)->lockForUpdate()->first();
                if ($obat) {
                    $obat->increment('stok_obat', $pemberian->jumlah);
                }
                $pemberian->delete();
            }

            $kunjungan->detailPemeriksaan()?->delete();
            $kunjungan->delete();
        });

        return redirect()->route('kunjungan.index')
            ->with('success', 'Data kunjungan berhasil dihapus');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Petugas;
use App\Models\Siswa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class KunjunganController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $sort = 'tanggal_kunjungan';
        $direction = $request->input('direction') === 'asc' ? 'asc' : 'desc';

        $kunjungan = Kunjungan::select(['id_kunjungan', 'id_siswa', 'id_petugas', 'tanggal_kunjungan', 'waktu_kunjungan', 'keluhan'])->with(['siswa.kelas', 'petugas', 'detailPemeriksaan', 'daftarObat'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('keluhan', 'like', "%{$search}%")
                    ->orWhereHas('siswa', fn ($siswaQuery) => $siswaQuery->where('nama_siswa', 'like', "%{$search}%")->orWhere('nis', 'like', "%{$search}%"));
            })
            ->orderBy($sort, $direction)
            ->orderBy('waktu_kunjungan', $direction)
            ->get();

        return view('kunjungan.index', compact('kunjungan', 'search', 'sort', 'direction'));
    }

    public function create(): View
    {
        $selectedSiswa = old('id_siswa')
            ? Siswa::with(['kelas', 'rayon'])->find(old('id_siswa'))
            : null;
        $petugas = Petugas::orderBy('nama_petugas')->get();
        $petugasAktif = Auth::user()?->petugas;

        return view('kunjungan.create', compact('selectedSiswa', 'petugas', 'petugasAktif'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_siswa' => ['required', 'exists:siswa,id_siswa'], 'id_petugas' => ['nullable', 'exists:petugas,id_petugas'],
            'tanggal_kunjungan' => ['required', 'date'], 'waktu_kunjungan' => ['required'], 'keluhan' => ['required', 'string'],
        ], [
            'id_siswa.required' => 'Siswa wajib dipilih.', 'tanggal_kunjungan.required' => 'Tanggal kunjungan wajib diisi.',
            'waktu_kunjungan.required' => 'Waktu kunjungan wajib diisi.', 'keluhan.required' => 'Keluhan wajib diisi.',
        ]);
        $data['id_petugas'] = $data['id_petugas'] ?? Auth::user()?->petugas?->id_petugas;

        if (empty($data['id_petugas'])) {
            return back()
                ->withErrors(['id_petugas' => 'Petugas wajib dipilih atau akun Anda harus terhubung dengan data petugas.'])
                ->withInput();
        }

        $kunjungan = Kunjungan::create($data);

        return redirect()->route('kunjungan.show', $kunjungan->id_kunjungan)
            ->with('success', 'Data kunjungan berhasil dicatat. Silakan lanjutkan pemeriksaan siswa.');
    }

    public function show(string $id): View
    {
        $kunjungan = Kunjungan::select(['id_kunjungan', 'id_siswa', 'id_petugas', 'tanggal_kunjungan', 'waktu_kunjungan', 'keluhan'])->with(['siswa.kelas', 'siswa.rayon', 'petugas', 'detailPemeriksaan', 'daftarObat'])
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
            'id_siswa' => ['required', 'exists:siswa,id_siswa'], 'id_petugas' => ['nullable', 'exists:petugas,id_petugas'],
            'tanggal_kunjungan' => ['required', 'date'], 'waktu_kunjungan' => ['required'], 'keluhan' => ['required', 'string'],
        ], [
            'id_siswa.required' => 'Siswa wajib dipilih.', 'tanggal_kunjungan.required' => 'Tanggal kunjungan wajib diisi.',
            'waktu_kunjungan.required' => 'Waktu kunjungan wajib diisi.', 'keluhan.required' => 'Keluhan wajib diisi.',
        ]);
        $data['id_petugas'] = $data['id_petugas'] ?? $kunjungan->id_petugas;

        $kunjungan->update($data);

        return redirect()->route('kunjungan.index')
            ->with('success', 'Data kunjungan berhasil diperbarui');
    }

    public function destroy(string $id): RedirectResponse
    {
        Kunjungan::select(['id_kunjungan', 'id_siswa', 'id_petugas', 'tanggal_kunjungan', 'waktu_kunjungan', 'keluhan'])->findOrFail($id)->delete();

        return redirect()->route('kunjungan.index')
            ->with('success', 'Data kunjungan berhasil dihapus');
    }

    public function cariSiswa(Request $request): JsonResponse
    {
        $search = trim($request->string('q')->toString());

        if (mb_strlen($search) < 2) {
            return response()->json([]);
        }

        $siswa = Siswa::with(['kelas', 'rayon'])
            ->where(function ($query) use ($search): void {
                $query->where('nama_siswa', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%");
            })
            ->orderBy('nama_siswa')
            ->limit(10)
            ->get()
            ->map(fn (Siswa $item): array => [
                'id_siswa' => $item->id_siswa,
                'nama_siswa' => $item->nama_siswa,
                'nis' => $item->nis,
                'nama_kelas' => $item->kelas?->nama_kelas,
                'nama_rayon' => $item->rayon?->nama_rayon,
            ]);

        return response()->json($siswa);
    }
}

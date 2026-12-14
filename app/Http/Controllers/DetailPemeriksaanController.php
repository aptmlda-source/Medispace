<?php

namespace App\Http\Controllers;

use App\Models\DetailPemeriksaan;
use App\Models\Kunjungan;
use App\Models\Obat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DetailPemeriksaanController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $direction = $request->input('direction') === 'asc' ? 'asc' : 'desc';

        $pemeriksaan = DetailPemeriksaan::with(['kunjungan' => fn ($query) => $query->select(['id_kunjungan', 'id_siswa', 'id_petugas', 'tanggal_kunjungan', 'waktu_kunjungan', 'keluhan']), 'kunjungan.siswa'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('kondisi_siswa', 'like', "%{$search}%")
                    ->orWhere('tindakan', 'like', "%{$search}%")
                    ->orWhereHas('kunjungan.siswa', fn ($siswaQuery) => $siswaQuery->where('nama_siswa', 'like', "%{$search}%"));
            })
            ->orderBy('created_at', $direction)
            ->get();

        return view('detail_pemeriksaan.index', compact('pemeriksaan', 'search', 'direction'));
    }

    public function create(Request $request): View
    {
        $kunjungan = Kunjungan::select(['id_kunjungan', 'id_siswa', 'tanggal_kunjungan'])
            ->with('siswa')
            ->whereDoesntHave('detailPemeriksaan')
            ->orderByDesc('tanggal_kunjungan')
            ->get();
        $selectedKunjunganId = $request->input('id_kunjungan');

        return view('detail_pemeriksaan.create', compact('kunjungan', 'selectedKunjunganId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_kunjungan' => ['required', 'exists:kunjungan,id_kunjungan', Rule::unique('detail_pemeriksaan', 'id_kunjungan')],
            'suhu_tubuh' => ['required', 'numeric', 'between:30,45'],
            'tekanan_darah' => ['required', 'string', 'max:50'],
            'kondisi_siswa' => ['required', 'string'],
            'tindakan' => ['required', 'string'],
            'catatan' => ['nullable', 'string'],
        ], [
            'id_kunjungan.required' => 'Kunjungan wajib dipilih.',
            'id_kunjungan.unique' => 'Kunjungan ini sudah memiliki data pemeriksaan.',
            'suhu_tubuh.required' => 'Suhu tubuh wajib diisi.',
            'suhu_tubuh.between' => 'Suhu tubuh harus di antara 30 hingga 45 derajat.',
            'tekanan_darah.required' => 'Tekanan darah wajib diisi.',
            'kondisi_siswa.required' => 'Kondisi siswa wajib diisi.',
            'tindakan.required' => 'Tindakan wajib diisi.',
        ]);

        DB::transaction(function () use ($validated): void {
            DetailPemeriksaan::create($validated);

            $petugasId = Auth::user()?->petugas?->id_petugas;
            if ($petugasId !== null) {
                Kunjungan::where('id_kunjungan', $validated['id_kunjungan'])
                    ->whereNull('id_petugas')
                    ->update(['id_petugas' => $petugasId]);
            }
        });

        if ($request->input('redirect_to') === 'kunjungan') {
            return redirect()->route('kunjungan.show', $validated['id_kunjungan'])
                ->with('success', 'Detail pemeriksaan berhasil disimpan.');
        }

        return redirect()->route('detail_pemeriksaan.index')
            ->with('success', 'Data pemeriksaan berhasil ditambahkan');
    }

    public function show(string $id): View
    {
        $pemeriksaan = DetailPemeriksaan::with([
            'kunjungan' => fn ($query) => $query->select(['id_kunjungan', 'id_siswa', 'id_petugas', 'tanggal_kunjungan', 'waktu_kunjungan', 'keluhan']),
            'kunjungan.siswa.kelas',
            'kunjungan.siswa.rayon',
            'kunjungan.petugas',
            'kunjungan.daftarObat',
        ])->findOrFail($id);

        return view('detail_pemeriksaan.show', compact('pemeriksaan'));
    }

    public function edit(string $id): View
    {
        $pemeriksaan = DetailPemeriksaan::with('kunjungan.daftarObat')->findOrFail($id);
        $kunjungan = Kunjungan::select(['id_kunjungan', 'id_siswa', 'tanggal_kunjungan'])->with('siswa')->orderByDesc('tanggal_kunjungan')->get();
        $obats = Obat::orderBy('nama_obat')->get();

        return view('detail_pemeriksaan.edit', compact('pemeriksaan', 'kunjungan', 'obats'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $pemeriksaan = DetailPemeriksaan::findOrFail($id);
        $pemeriksaan->update($request->validate([
            'id_kunjungan' => ['required', 'exists:kunjungan,id_kunjungan', Rule::unique('detail_pemeriksaan', 'id_kunjungan')->ignore($pemeriksaan->id_detail, 'id_detail')],
            'suhu_tubuh' => ['required', 'numeric', 'between:30,45'],
            'tekanan_darah' => ['required', 'string', 'max:50'],
            'kondisi_siswa' => ['required', 'string'],
            'tindakan' => ['required', 'string'],
            'catatan' => ['nullable', 'string'],
        ], [
            'id_kunjungan.required' => 'Kunjungan wajib dipilih.',
            'id_kunjungan.unique' => 'Kunjungan ini sudah memiliki data pemeriksaan.',
            'suhu_tubuh.required' => 'Suhu tubuh wajib diisi.',
            'suhu_tubuh.between' => 'Suhu tubuh harus di antara 30 hingga 45 derajat.',
            'tekanan_darah.required' => 'Tekanan darah wajib diisi.',
            'kondisi_siswa.required' => 'Kondisi siswa wajib diisi.',
            'tindakan.required' => 'Tindakan wajib diisi.',
        ]));

        return redirect()->route('detail_pemeriksaan.index')
            ->with('success', 'Data pemeriksaan berhasil diperbarui');
    }

    public function destroy(string $id): RedirectResponse
    {
        $pemeriksaan = DetailPemeriksaan::findOrFail($id);
        $pemeriksaan->delete();

        return redirect()->route('detail_pemeriksaan.index')
            ->with('success', 'Data pemeriksaan berhasil dihapus');
    }
}

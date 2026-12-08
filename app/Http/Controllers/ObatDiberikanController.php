<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\ObatDiberikan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

class ObatDiberikanController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $obatDiberikan = ObatDiberikan::with(['kunjungan' => fn ($query) => $query->select(['id_kunjungan', 'id_siswa', 'id_petugas', 'tanggal_kunjungan', 'waktu_kunjungan', 'keluhan']), 'kunjungan.siswa', 'obat'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('aturan_pemberian', 'like', "%{$search}%")
                    ->orWhereHas('obat', fn ($obatQuery) => $obatQuery->where('nama_obat', 'like', "%{$search}%"))
                    ->orWhereHas('kunjungan.siswa', fn ($siswaQuery) => $siswaQuery->where('nama_siswa', 'like', "%{$search}%"));
            })
            ->orderByDesc('id_obat_diberikan')
            ->get();

        return view('obat_diberikan.index', compact('obatDiberikan', 'search'));
    }

    public function create(Request $request): View
    {
        $kunjungan = Kunjungan::select(['id_kunjungan', 'id_siswa', 'tanggal_kunjungan'])->with('siswa')->orderByDesc('tanggal_kunjungan')->get();
        $obat = Obat::orderBy('nama_obat')->get();
        $selectedKunjunganId = $request->input('id_kunjungan');

        return view('obat_diberikan.create', compact('kunjungan', 'obat', 'selectedKunjunganId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_kunjungan' => ['required', 'exists:kunjungan,id_kunjungan'], 'id_obat' => ['required', 'exists:obat,id_obat'],
            'jumlah' => ['required', 'integer', 'min:1'], 'aturan_pemberian' => ['nullable', 'string', 'max:255'],
        ], [
            'id_kunjungan.required' => 'Kunjungan wajib dipilih.', 'id_obat.required' => 'Obat wajib dipilih.',
            'jumlah.required' => 'Jumlah obat wajib diisi.', 'jumlah.min' => 'Jumlah obat minimal 1.',
        ]);

        try {
            DB::transaction(function () use ($data): void {
                $obat = Obat::where('id_obat', $data['id_obat'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($obat->stok_obat < $data['jumlah']) {
                    throw new RuntimeException('Stok obat tidak mencukupi (tersedia: '.$obat->stok_obat.' '.$obat->satuan.').');
                }

                ObatDiberikan::create($data);
                $obat->decrement('stok_obat', $data['jumlah']);
            });
        } catch (RuntimeException $e) {
            return back()->withErrors(['jumlah' => $e->getMessage()])->withInput();
        }

        if ($request->input('redirect_to') === 'kunjungan') {
            return redirect()->route('kunjungan.show', $data['id_kunjungan'])
                ->with('success', 'Obat berhasil diberikan dan stok diperbarui.');
        }

        if ($request->input('redirect_to') === 'pemeriksaan') {
            $detailId = Kunjungan::findOrFail($data['id_kunjungan'])->detailPemeriksaan?->id_detail;

            if ($detailId) {
                return redirect()->route('detail_pemeriksaan.edit', $detailId)
                    ->with('success', 'Obat berhasil diberikan dan stok diperbarui.');
            }
        }

        return redirect()->route('obat_diberikan.index')
            ->with('success', 'Obat berhasil diberikan dan stok diperbarui');
    }

    public function edit(string $id): View
    {
        $obatDiberikan = ObatDiberikan::findOrFail($id);
        $kunjungan = Kunjungan::select(['id_kunjungan', 'id_siswa', 'tanggal_kunjungan'])->with('siswa')->orderByDesc('tanggal_kunjungan')->get();
        $obat = Obat::orderBy('nama_obat')->get();

        return view('obat_diberikan.edit', compact('obatDiberikan', 'kunjungan', 'obat'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $obatDiberikan = ObatDiberikan::findOrFail($id);
        $data = $request->validate([
            'id_kunjungan' => ['required', 'exists:kunjungan,id_kunjungan'], 'id_obat' => ['required', 'exists:obat,id_obat'],
            'jumlah' => ['required', 'integer', 'min:1'], 'aturan_pemberian' => ['nullable', 'string', 'max:255'],
        ], [
            'id_kunjungan.required' => 'Kunjungan wajib dipilih.', 'id_obat.required' => 'Obat wajib dipilih.',
            'jumlah.required' => 'Jumlah obat wajib diisi.', 'jumlah.min' => 'Jumlah obat minimal 1.',
        ]);

        try {
            DB::transaction(function () use ($data, $obatDiberikan): void {
                $obatLama = Obat::where('id_obat', $obatDiberikan->id_obat)
                    ->lockForUpdate()
                    ->firstOrFail();
                $obatLama->increment('stok_obat', $obatDiberikan->jumlah);

                $obatBaru = Obat::where('id_obat', $data['id_obat'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($obatBaru->stok_obat < $data['jumlah']) {
                    throw new RuntimeException('Stok obat tidak mencukupi (tersedia: '.$obatBaru->stok_obat.' '.$obatBaru->satuan.').');
                }

                $obatBaru->decrement('stok_obat', $data['jumlah']);
                $obatDiberikan->update($data);
            });
        } catch (RuntimeException $e) {
            return back()->withErrors(['jumlah' => $e->getMessage()])->withInput();
        }

        return redirect()->route('obat_diberikan.index')
            ->with('success', 'Data obat diberikan berhasil diperbarui');
    }

    public function destroy(string $id): RedirectResponse
    {
        $obatDiberikan = ObatDiberikan::findOrFail($id);
        $kunjunganId = $obatDiberikan->id_kunjungan;

        DB::transaction(function () use ($obatDiberikan): void {
            $obat = Obat::where('id_obat', $obatDiberikan->id_obat)
                ->lockForUpdate()
                ->firstOrFail();

            $obat->increment('stok_obat', $obatDiberikan->jumlah);
            $obatDiberikan->delete();
        });

        if (request()->input('redirect_to') === 'kunjungan') {
            return redirect()->route('kunjungan.show', $kunjunganId)
                ->with('success', 'Pemberian obat dibatalkan dan stok dikembalikan.');
        }

        if (request()->input('redirect_to') === 'pemeriksaan') {
            $detailId = Kunjungan::findOrFail($kunjunganId)->detailPemeriksaan?->id_detail;

            if ($detailId) {
                return redirect()->route('detail_pemeriksaan.edit', $detailId)
                    ->with('success', 'Pemberian obat dibatalkan dan stok dikembalikan.');
            }
        }

        return redirect()->route('obat_diberikan.index')
            ->with('success', 'Data obat diberikan berhasil dihapus');
    }
}

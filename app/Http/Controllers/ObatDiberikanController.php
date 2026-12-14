<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\ObatDiberikan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ObatDiberikanController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_kunjungan' => ['required', 'exists:kunjungan,id_kunjungan'],
            'id_obat' => ['required', 'exists:obat,id_obat'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'aturan_pemberian' => ['required', 'string', 'max:255'],
        ], [
            'id_kunjungan.required' => 'Kunjungan wajib dipilih.',
            'id_obat.required' => 'Obat wajib dipilih.',
            'jumlah.required' => 'Jumlah obat wajib diisi.',
            'jumlah.min' => 'Jumlah obat minimal 1.',
        ]);

        try {
            DB::transaction(function () use ($data): void {
                $kunjungan = Kunjungan::where('id_kunjungan', $data['id_kunjungan'])
                    ->lockForUpdate()
                    ->firstOrFail();
                $obat = Obat::where('id_obat', $data['id_obat'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($obat->stok_obat < $data['jumlah']) {
                    throw new RuntimeException('Stok obat tidak mencukupi (tersedia: '.$obat->stok_obat.' '.$obat->satuan.').');
                }

                ObatDiberikan::create($data);
                $obat->decrement('stok_obat', $data['jumlah']);
                $kunjungan->update(['status_obat' => 'diberi']);
            });
        } catch (RuntimeException $e) {
            return back()->withErrors(['jumlah' => $e->getMessage()])->withInput();
        }

        if ($request->input('redirect_to') === 'pemeriksaan') {
            $detailId = Kunjungan::findOrFail($data['id_kunjungan'])->detailPemeriksaan?->id_detail;

            if ($detailId) {
                return redirect()->route('detail_pemeriksaan.edit', $detailId)
                    ->with('success', 'Obat berhasil diberikan dan stok diperbarui.');
            }
        }

        return redirect()->route('kunjungan.show', $data['id_kunjungan'])
            ->with('success', 'Obat berhasil diberikan dan stok diperbarui.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $obatDiberikan = ObatDiberikan::findOrFail($id);
        $kunjunganId = $obatDiberikan->id_kunjungan;

        DB::transaction(function () use ($obatDiberikan, $kunjunganId): void {
            $obat = Obat::where('id_obat', $obatDiberikan->id_obat)
                ->lockForUpdate()
                ->firstOrFail();

            $obat->increment('stok_obat', $obatDiberikan->jumlah);
            $obatDiberikan->delete();

            $kunjungan = Kunjungan::where('id_kunjungan', $kunjunganId)
                ->lockForUpdate()
                ->firstOrFail();
            $kunjungan->update([
                'status_obat' => $kunjungan->obatDiberikan()->exists() ? 'diberi' : 'tidak_diberi',
            ]);
        });

        if (request()->input('redirect_to') === 'pemeriksaan') {
            $detailId = Kunjungan::findOrFail($kunjunganId)->detailPemeriksaan?->id_detail;

            if ($detailId) {
                return redirect()->route('detail_pemeriksaan.edit', $detailId)
                    ->with('success', 'Pemberian obat dibatalkan dan stok dikembalikan.');
            }
        }

        return redirect()->route('kunjungan.show', $kunjunganId)
            ->with('success', 'Pemberian obat dibatalkan dan stok dikembalikan.');
    }
}

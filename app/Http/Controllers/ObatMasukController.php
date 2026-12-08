<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\ObatMasuk;
use App\Models\Petugas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

class ObatMasukController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $direction = $request->input('direction') === 'asc' ? 'asc' : 'desc';

        $obatMasuk = ObatMasuk::with(['obat', 'petugas'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('sumber_obat', 'like', "%{$search}%")
                    ->orWhereHas('obat', fn ($obatQuery) => $obatQuery->where('nama_obat', 'like', "%{$search}%"));
            })
            ->orderBy('tanggal_masuk', $direction)
            ->get();

        return view('obat_masuk.index', compact('obatMasuk', 'search', 'direction'));
    }

    public function create(): View
    {
        $obat = Obat::orderBy('nama_obat')->get();
        $petugas = Petugas::orderBy('nama_petugas')->get();
        $petugasAktif = Auth::user()?->petugas;

        return view('obat_masuk.create', compact('obat', 'petugas', 'petugasAktif'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_obat' => ['required', 'exists:obat,id_obat'], 'id_petugas' => ['nullable', 'exists:petugas,id_petugas'],
            'jumlah' => ['required', 'integer', 'min:1'], 'sumber_obat' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'], 'tanggal_masuk' => ['required', 'date'],
        ], [
            'id_obat.required' => 'Obat wajib dipilih.', 'jumlah.required' => 'Jumlah masuk wajib diisi.',
            'jumlah.min' => 'Jumlah masuk minimal 1.', 'sumber_obat.required' => 'Sumber obat wajib diisi.',
            'tanggal_masuk.required' => 'Tanggal masuk wajib diisi.',
        ]);
        $data['id_petugas'] = $data['id_petugas'] ?? Auth::user()?->petugas?->id_petugas;

        if (empty($data['id_petugas'])) {
            return back()
                ->withErrors(['id_petugas' => 'Petugas wajib dipilih atau akun Anda harus terhubung dengan data petugas.'])
                ->withInput();
        }

        DB::transaction(function () use ($data): void {
            ObatMasuk::create($data);

            $obat = Obat::where('id_obat', $data['id_obat'])->lockForUpdate()->firstOrFail();
            $obat->increment('stok_obat', $data['jumlah']);
        });

        return redirect()->route('obat_masuk.index')
            ->with('success', 'Obat masuk berhasil dicatat dan stok diperbarui');
    }

    public function edit(string $id): View
    {
        $obatMasuk = ObatMasuk::findOrFail($id);
        $obat = Obat::orderBy('nama_obat')->get();
        $petugas = Petugas::orderBy('nama_petugas')->get();

        return view('obat_masuk.edit', compact('obatMasuk', 'obat', 'petugas'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $obatMasuk = ObatMasuk::findOrFail($id);
        $data = $request->validate([
            'id_obat' => ['required', 'exists:obat,id_obat'], 'id_petugas' => ['nullable', 'exists:petugas,id_petugas'],
            'jumlah' => ['required', 'integer', 'min:1'], 'sumber_obat' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'], 'tanggal_masuk' => ['required', 'date'],
        ], [
            'id_obat.required' => 'Obat wajib dipilih.', 'jumlah.required' => 'Jumlah masuk wajib diisi.',
            'jumlah.min' => 'Jumlah masuk minimal 1.', 'sumber_obat.required' => 'Sumber obat wajib diisi.',
            'tanggal_masuk.required' => 'Tanggal masuk wajib diisi.',
        ]);
        $data['id_petugas'] = $data['id_petugas'] ?? $obatMasuk->id_petugas;

        try {
            DB::transaction(function () use ($data, $obatMasuk): void {
                $obatLama = Obat::where('id_obat', $obatMasuk->id_obat)->lockForUpdate()->firstOrFail();
                if ($obatLama->stok_obat < $obatMasuk->jumlah) {
                    throw new RuntimeException('Stok obat saat ini lebih kecil dari jumlah masuk sebelumnya.');
                }
                $obatLama->decrement('stok_obat', $obatMasuk->jumlah);

                $obatBaru = Obat::where('id_obat', $data['id_obat'])->lockForUpdate()->firstOrFail();
                $obatBaru->increment('stok_obat', $data['jumlah']);

                $obatMasuk->update($data);
            });
        } catch (RuntimeException $e) {
            return back()->withErrors(['jumlah' => $e->getMessage()])->withInput();
        }

        return redirect()->route('obat_masuk.index')
            ->with('success', 'Data obat masuk berhasil diperbarui');
    }

    public function destroy(string $id): RedirectResponse
    {
        $obatMasuk = ObatMasuk::findOrFail($id);

        try {
            DB::transaction(function () use ($obatMasuk): void {
                $obat = Obat::where('id_obat', $obatMasuk->id_obat)->lockForUpdate()->firstOrFail();
                if ($obat->stok_obat < $obatMasuk->jumlah) {
                    throw new RuntimeException('Data tidak dapat dihapus karena sebagian stok obat sudah terpakai.');
                }
                $obat->decrement('stok_obat', $obatMasuk->jumlah);
                $obatMasuk->delete();
            });
        } catch (RuntimeException $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }

        return redirect()->route('obat_masuk.index')
            ->with('success', 'Data obat masuk berhasil dihapus');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\KategoriObat;
use App\Models\Obat;
use App\Models\ObatMasuk;
use App\Models\Petugas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ObatController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('search')->toString());
        $sort = in_array($request->input('sort'), ['nama_obat', 'stok_obat', 'expired_date'], true)
            ? $request->input('sort')
            : 'nama_obat';
        $kategoriId = $request->integer('id_kategori') ?: null;
        $statusStok = in_array($request->input('status_stok'), ['menipis', 'aman'], true)
            ? $request->input('status_stok')
            : '';
        $directionMasuk = $request->input('direction_masuk') === 'asc' ? 'asc' : 'desc';

        $obat = Obat::with([
            'kategori',
            'obatMasuk' => fn ($query) => $query
                ->with('petugas')
                ->orderBy('tanggal_masuk', $directionMasuk)
                ->orderBy('id_obat_masuk', $directionMasuk),
        ])
            ->when($kategoriId, fn ($query) => $query->where('id_kategori', $kategoriId))
            ->when($statusStok === 'menipis', fn ($query) => $query->whereColumn('stok_obat', '<=', 'stok_minimum'))
            ->when($statusStok === 'aman', fn ($query) => $query->whereColumn('stok_obat', '>', 'stok_minimum'))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('nama_obat', 'like', "%{$search}%")
                        ->orWhereHas('kategori', fn ($kategoriQuery) => $kategoriQuery->where('nama_kategori', 'like', "%{$search}%"))
                        ->orWhereHas('obatMasuk', fn ($masukQuery) => $masukQuery->where('sumber_obat', 'like', "%{$search}%"));
                });
            })
            ->orderBy($sort, 'asc')
            ->get();

        $allObat = Obat::orderBy('nama_obat')->get();
        $kategoris = KategoriObat::orderBy('nama_kategori')->get();
        $petugas = Petugas::orderBy('nama_petugas')->get();
        $petugasAktif = Auth::user()?->petugas;

        $totalJenisObat = $allObat->count();
        $totalStok = $allObat->sum('stok_obat');
        $stokMenipisCount = $allObat->filter->isStokMenipis()->count();
        $totalObatMasuk = ObatMasuk::sum('jumlah');

        return view('obat.index', compact(
            'obat',
            'allObat',
            'kategoris',
            'petugas',
            'petugasAktif',
            'search',
            'sort',
            'kategoriId',
            'statusStok',
            'directionMasuk',
            'totalJenisObat',
            'totalStok',
            'stokMenipisCount',
            'totalObatMasuk'
        ));
    }

    public function create(): View
    {
        $kategori = KategoriObat::orderBy('nama_kategori')->get();

        return view('obat.create', compact('kategori'));
    }

    // ngembaliin respons pengalihan halaman
    public function store(Request $request): RedirectResponse
    {
        Obat::create($request->validate([
            'nama_obat' => ['required', 'string', 'max:255'], 'id_kategori' => ['required', 'exists:kategori_obat,id_kategori'],
            'satuan' => ['required', 'string', 'max:50'], 'stok_obat' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'], 'expired_date' => ['required', 'date'], 'deskripsi' => ['nullable', 'string'],
        ], [
            'nama_obat.required' => 'Nama obat wajib diisi.', 'id_kategori.required' => 'Kategori obat wajib dipilih.',
            'satuan.required' => 'Satuan wajib diisi.', 'stok_obat.required' => 'Stok obat wajib diisi.',
            'stok_minimum.required' => 'Stok minimum wajib diisi.', 'expired_date.required' => 'Tanggal kedaluwarsa wajib diisi.',
        ]));

        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil ditambahkan');
    }

    public function edit(string $id): View
    {
        $obat = Obat::findOrFail($id);
        $kategori = KategoriObat::orderBy('nama_kategori')->get();

        return view('obat.edit', compact('obat', 'kategori'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $obat = Obat::findOrFail($id);
        $obat->update($request->validate([
            'nama_obat' => ['required', 'string', 'max:255'], 'id_kategori' => ['required', 'exists:kategori_obat,id_kategori'],
            'satuan' => ['required', 'string', 'max:50'], 'stok_obat' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'], 'expired_date' => ['required', 'date'], 'deskripsi' => ['nullable', 'string'],
        ], [
            'nama_obat.required' => 'Nama obat wajib diisi.', 'id_kategori.required' => 'Kategori obat wajib dipilih.',
            'satuan.required' => 'Satuan wajib diisi.', 'stok_obat.required' => 'Stok obat wajib diisi.',
            'stok_minimum.required' => 'Stok minimum wajib diisi.', 'expired_date.required' => 'Tanggal kedaluwarsa wajib diisi.',
        ]));

        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil diperbarui');
    }

    public function destroy(string $id): RedirectResponse
    {
        $obat = Obat::findOrFail($id);

        if ($obat->obatMasuk()->exists() || $obat->obatDiberikan()->exists()) {
            return redirect()->route('obat.index')
                ->withErrors(['error' => 'Data obat tidak dapat dihapus karena sudah memiliki riwayat obat masuk atau pemberian obat.']);
        }

        $obat->delete();

        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil dihapus');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\KategoriObat;
use App\Models\Obat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ObatController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $sort = in_array($request->input('sort'), ['nama_obat', 'stok_obat', 'expired_date'], true)
            ? $request->input('sort')
            : 'nama_obat';

        $obat = Obat::with('kategori')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('nama_obat', 'like', "%{$search}%")
                    ->orWhereHas('kategori', fn ($kategoriQuery) => $kategoriQuery->where('nama_kategori', 'like', "%{$search}%"));
            })
            ->orderBy($sort, 'asc')
            ->get();

        return view('obat.index', compact('obat', 'search', 'sort'));
    }

    public function create(): View
    {
        $kategori = KategoriObat::orderBy('nama_kategori')->get();

        return view('obat.create', compact('kategori'));
    }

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
        $obat->delete();

        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil dihapus');
    }
}

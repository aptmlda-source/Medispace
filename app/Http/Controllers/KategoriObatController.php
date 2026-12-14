<?php

namespace App\Http\Controllers;

use App\Models\KategoriObat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KategoriObatController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $direction = $request->input('direction') === 'desc' ? 'desc' : 'asc';

        $kategori = KategoriObat::withCount('obat')
            ->when($search !== '', fn ($query) => $query->where('nama_kategori', 'like', "%{$search}%"))
            ->orderBy('nama_kategori', $direction)
            ->get();

        return view('kategori_obat.index', compact('kategori', 'search', 'direction'));
    }

    public function create(): View
    {
        return view('kategori_obat.create');
    }

    public function store(Request $request): RedirectResponse
    {
        KategoriObat::create($request->validate(['nama_kategori' => ['required', 'string', 'max:255'], 'deskripsi' => ['nullable', 'string']], ['nama_kategori.required' => 'Nama kategori wajib diisi.']));

        return redirect()->route('kategori_obat.index')
            ->with('success', 'Kategori obat berhasil ditambahkan');
    }

    public function edit(string $id): View
    {
        $kategori = KategoriObat::findOrFail($id);

        return view('kategori_obat.edit', compact('kategori'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $kategori = KategoriObat::findOrFail($id);
        $kategori->update($request->validate(['nama_kategori' => ['required', 'string', 'max:255'], 'deskripsi' => ['nullable', 'string']], ['nama_kategori.required' => 'Nama kategori wajib diisi.']));

        return redirect()->route('kategori_obat.index')
            ->with('success', 'Kategori obat berhasil diperbarui');
    }

    public function destroy(string $id): RedirectResponse
    {
        $kategori = KategoriObat::findOrFail($id);

        if ($kategori->obat()->exists()) {
            return redirect()->route('kategori_obat.index')
                ->withErrors(['error' => 'Kategori obat tidak dapat dihapus karena masih digunakan oleh data obat.']);
        }

        $kategori->delete();

        return redirect()->route('kategori_obat.index')
            ->with('success', 'Kategori obat berhasil dihapus');
    }
}

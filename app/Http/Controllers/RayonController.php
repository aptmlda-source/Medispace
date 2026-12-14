<?php

namespace App\Http\Controllers;

use App\Models\Rayon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RayonController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $direction = $request->input('direction') === 'desc' ? 'desc' : 'asc';

        $rayons = Rayon::withCount('siswa')
            ->when($search !== '', fn ($query) => $query->where('nama_rayon', 'like', "%{$search}%"))
            ->orderBy('nama_rayon', $direction)
            ->get();

        return view('rayon.index', compact('rayons', 'search', 'direction'));
    }

    public function create(): View
    {
        return view('rayon.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Rayon::create($request->validate(['nama_rayon' => ['required', 'string', 'max:255']], ['nama_rayon.required' => 'Nama rayon wajib diisi.']));

        return redirect()->route('rayon.index')
            ->with('success', 'Rayon berhasil ditambahkan!');
    }

    public function edit(string $id): View
    {
        $rayon = Rayon::findOrFail($id);

        return view('rayon.edit', compact('rayon'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $rayon = Rayon::findOrFail($id);
        $rayon->update($request->validate(['nama_rayon' => ['required', 'string', 'max:255']], ['nama_rayon.required' => 'Nama rayon wajib diisi.']));

        return redirect()->route('rayon.index')
            ->with('success', 'Rayon berhasil diperbarui!');
    }

    public function destroy(string $id): RedirectResponse
    {
        $rayon = Rayon::findOrFail($id);

        if ($rayon->siswa()->exists()) {
            return redirect()->route('rayon.index')
                ->withErrors(['error' => 'Rayon tidak dapat dihapus karena masih memiliki data siswa.']);
        }

        $rayon->delete();

        return redirect()->route('rayon.index')
            ->with('success', 'Rayon berhasil dihapus!');
    }
}

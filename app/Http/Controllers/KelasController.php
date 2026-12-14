<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KelasController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $direction = $request->input('direction') === 'desc' ? 'desc' : 'asc';

        $kelas = Kelas::withCount('siswa')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('nama_kelas', 'like', "%{$search}%");
            })
            ->orderBy('nama_kelas', $direction)
            ->get();

        return view('kelas.index', compact('kelas', 'search', 'direction'));
    }

    public function create(): View
    {
        return view('kelas.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Kelas::create($request->validate(['nama_kelas' => ['required', 'string', 'max:255']], ['nama_kelas.required' => 'Nama kelas wajib diisi.']));

        return redirect()->route('kelas.index')
            ->with('success', 'Kelas berhasil ditambahkan!');
    }

    public function edit(string $id): View
    {
        $kelas = Kelas::findOrFail($id);

        return view('kelas.edit', compact('kelas'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->update($request->validate(['nama_kelas' => ['required', 'string', 'max:255']], ['nama_kelas.required' => 'Nama kelas wajib diisi.']));

        return redirect()->route('kelas.index')
            ->with('success', 'Kelas berhasil diperbarui!');
    }

    public function destroy(string $id): RedirectResponse
    {
        $kelas = Kelas::findOrFail($id);

        if ($kelas->siswa()->exists()) {
            return redirect()->route('kelas.index')
                ->withErrors(['error' => 'Kelas tidak dapat dihapus karena masih memiliki data siswa.']);
        }

        $kelas->delete();

        return redirect()->route('kelas.index')
            ->with('success', 'Kelas berhasil dihapus!');
    }
}

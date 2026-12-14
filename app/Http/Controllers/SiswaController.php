<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Rayon;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SiswaController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $sort = in_array($request->input('sort'), ['nis', 'nama_siswa', 'tanggal_lahir'], true)
            ? $request->input('sort')
            : 'nama_siswa';
        $direction = $request->input('direction') === 'desc' ? 'desc' : 'asc';
        $kelasId = $request->integer('kelas') ?: null;
        $kelasTerpilih = $kelasId ? Kelas::find($kelasId) : null;
        $rayonId = $request->integer('rayon') ?: null;
        $rayonTerpilih = $rayonId ? Rayon::find($rayonId) : null;

        $siswas = Siswa::with(['kelas', 'rayon'])
            ->when($kelasId, fn ($query) => $query->where('id_kelas', $kelasId))
            ->when($rayonId, fn ($query) => $query->where('id_rayon', $rayonId))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('nis', 'like', "%{$search}%")
                        ->orWhere('nama_siswa', 'like', "%{$search}%")
                        ->orWhereHas('kelas', fn ($kelasQuery) => $kelasQuery->where('nama_kelas', 'like', "%{$search}%"));
                });
            })
            ->orderBy($sort, $direction)
            ->get();

        return view('siswa.index', compact('siswas', 'search', 'sort', 'direction', 'kelasId', 'kelasTerpilih', 'rayonId', 'rayonTerpilih'));
    }

    public function create(): View
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $rayons = Rayon::orderBy('nama_rayon')->get();

        return view('siswa.create', compact('kelas', 'rayons'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nis' => ['required', 'string', 'max:50', Rule::unique('siswa', 'nis')],
            'nama_siswa' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tanggal_lahir' => ['required', 'date'],
            'id_kelas' => ['required', 'exists:kelas,id_kelas'],
            'id_rayon' => ['required', 'exists:rayon,id_rayon'],
        ], [
            'nis.required' => 'NIS wajib diisi.',
            'nis.unique' => 'NIS sudah terdaftar.',
            'nama_siswa.required' => 'Nama siswa wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'id_kelas.required' => 'Kelas wajib dipilih.',
            'id_rayon.required' => 'Rayon wajib dipilih.',
            'id_rayon.exists' => 'Rayon yang dipilih tidak valid.',
        ]);
        Siswa::create($data);

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil ditambahkan');
    }

    public function edit(string $id): View
    {
        $siswa = Siswa::with(['kelas', 'rayon'])->findOrFail($id);
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $rayons = Rayon::orderBy('nama_rayon')->get();

        return view('siswa.edit', compact('siswa', 'kelas', 'rayons'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->update($request->validate([
            'nis' => ['required', 'string', 'max:50', Rule::unique('siswa', 'nis')->ignore($siswa->id_siswa, 'id_siswa')],
            'nama_siswa' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tanggal_lahir' => ['required', 'date'],
            'id_kelas' => ['required', 'exists:kelas,id_kelas'],
            'id_rayon' => ['required', 'exists:rayon,id_rayon'],
        ], [
            'nis.required' => 'NIS wajib diisi.',
            'nis.unique' => 'NIS sudah terdaftar.',
            'nama_siswa.required' => 'Nama siswa wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'id_kelas.required' => 'Kelas wajib dipilih.',
            'id_rayon.required' => 'Rayon wajib dipilih.',
            'id_rayon.exists' => 'Rayon yang dipilih tidak valid.',
        ]));

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui');
    }

    public function destroy(string $id): RedirectResponse
    {
        $siswa = Siswa::findOrFail($id);

        if ($siswa->kunjungan()->exists()) {
            return redirect()->route('siswa.index')
                ->withErrors(['error' => 'Data siswa tidak dapat dihapus karena masih memiliki riwayat kunjungan UKS.']);
        }

        $siswa->delete();

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil dihapus');
    }
}

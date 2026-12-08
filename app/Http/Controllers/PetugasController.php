<?php

namespace App\Http\Controllers;

use App\Models\Petugas;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class PetugasController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $direction = $request->input('direction') === 'desc' ? 'desc' : 'asc';

        $petugas = Petugas::when($search !== '', function ($query) use ($search): void {
            $query->where('nama_petugas', 'like', "%{$search}%")
                ->orWhere('username', 'like', "%{$search}%")
                ->orWhereHas('user', fn ($userQuery) => $userQuery->where('email', 'like', "%{$search}%"));
        })
            ->orderBy('nama_petugas', $direction)
            ->get();

        return view('petugas.index', compact('petugas', 'search', 'direction'));
    }

    public function create(): View
    {
        return view('petugas.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_petugas' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:3', 'max:50', 'alpha_dash', Rule::unique('petugas', 'username'), Rule::unique('users', 'username')],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['admin', 'petugas'])],
        ], [
            'nama_petugas.required' => 'Nama petugas wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, tanda hubung, dan garis bawah.',
            'username.unique' => 'Username sudah digunakan.',
            'email.required' => 'Email wajib diisi.', 'email.email' => 'Format email tidak valid.', 'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.', 'password.min' => 'Password minimal 8 karakter.',
            'role.required' => 'Peran wajib dipilih.',
        ]);

        DB::transaction(function () use ($validated): void {
            $hashedPassword = Hash::make($validated['password']);

            $user = User::create([
                'name' => $validated['nama_petugas'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => $hashedPassword,
                'role' => $validated['role'],
            ]);

            Petugas::create([
                'user_id' => $user->id,
                'nama_petugas' => $validated['nama_petugas'],
                'username' => $validated['username'],
                'password' => $hashedPassword,
                'role' => $validated['role'],
            ]);
        });

        return redirect()->route('petugas.index')
            ->with('success', 'Data petugas berhasil ditambahkan');
    }

    public function edit(string $id): View
    {
        $petugas = Petugas::findOrFail($id);

        return view('petugas.edit', compact('petugas'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $petugas = Petugas::findOrFail($id);
        $validated = $request->validate([
            'nama_petugas' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:3', 'max:50', 'alpha_dash', Rule::unique('petugas', 'username')->ignore($petugas->id_petugas, 'id_petugas'), Rule::unique('users', 'username')->ignore($petugas->user_id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($petugas->user_id)],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', Rule::in(['admin', 'petugas'])],
        ], [
            'nama_petugas.required' => 'Nama petugas wajib diisi.',
            'username.required' => 'Username wajib diisi.', 'username.alpha_dash' => 'Username hanya boleh huruf, angka, tanda hubung, dan garis bawah.', 'username.unique' => 'Username sudah digunakan.',
            'email.required' => 'Email wajib diisi.', 'email.email' => 'Format email tidak valid.', 'email.unique' => 'Email sudah digunakan.',
            'password.min' => 'Password minimal 8 karakter.', 'role.required' => 'Peran wajib dipilih.',
        ]);

        DB::transaction(function () use ($petugas, $validated): void {
            $dataPetugas = [
                'nama_petugas' => $validated['nama_petugas'],
                'username' => $validated['username'],
                'role' => $validated['role'],
            ];

            $dataUser = [
                'name' => $validated['nama_petugas'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'role' => $validated['role'],
            ];

            if (! empty($validated['password'])) {
                $hashedPassword = Hash::make($validated['password']);
                $dataPetugas['password'] = $hashedPassword;
                $dataUser['password'] = $hashedPassword;
            }

            if ($petugas->user) {
                $petugas->user->update($dataUser);
            } else {
                $user = User::create(array_merge($dataUser, [
                    'password' => $dataUser['password'] ?? $petugas->password,
                ]));
                $dataPetugas['user_id'] = $user->id;
            }

            $petugas->update($dataPetugas);
        });

        return redirect()->route('petugas.index')
            ->with('success', 'Data petugas berhasil diperbarui');
    }

    public function destroy(string $id): RedirectResponse
    {
        $petugas = Petugas::findOrFail($id);

        DB::transaction(function () use ($petugas): void {
            $user = $petugas->user;
            $petugas->delete();
            $user?->delete();
        });

        return redirect()->route('petugas.index')
            ->with('success', 'Data petugas berhasil dihapus');
    }
}

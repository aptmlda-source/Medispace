<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function index(): View
    {
        $user = Auth::user()->load(['petugas', 'siswa']);

        $kodeIdentitas = match (true) {
            $user->petugas !== null => 'PTG-'.sprintf('%03d', $user->petugas->id_petugas),
            $user->siswa !== null => 'NIS '.$user->siswa->nis,
            default => 'USR-'.sprintf('%03d', $user->id),
        };

        return view('profil.index', compact('user', 'kodeIdentitas'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:3', 'max:50', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
            'password' => ['nullable', 'required_with:password_confirmation', 'string', 'min:8', 'confirmed'],
            'password_confirmation' => ['nullable', 'required_with:password', 'string'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'password.required_with' => 'Password baru wajib diisi jika konfirmasi diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
            'password_confirmation.required_with' => 'Konfirmasi password wajib diisi jika password baru diisi.',
        ]);

        $data = [
            'name' => $validated['name'],
            'username' => $validated['username'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        DB::transaction(function () use ($user, $validated, $data): void {
            $user->update($data);

            if ($user->petugas) {
                $user->petugas->update([
                    'nama_petugas' => $validated['name'],
                    'username' => $validated['username'],
                    'password' => $data['password'] ?? $user->petugas->password,
                ]);
            }
        });

        return redirect()->route('profil.index')->with('success', 'Perubahan profil berhasil disimpan.');
    }
}

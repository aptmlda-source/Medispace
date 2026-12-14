<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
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
        $user = Auth::user()->load('petugas');

        $wantsPasswordChange = $request->filled('current_password')
            || $request->filled('password')
            || $request->filled('password_confirmation');

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:3', 'max:50', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
            'current_password' => [$wantsPasswordChange ? 'required' : 'nullable', 'string'],
            'password' => [$wantsPasswordChange ? 'required' : 'nullable', 'string', 'min:8', 'confirmed'],
            'password_confirmation' => [$wantsPasswordChange ? 'required' : 'nullable', 'string'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.min' => 'Username minimal 3 karakter.',
            'username.max' => 'Username maksimal 50 karakter.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'username.unique' => 'Username sudah digunakan.',
            'current_password.required' => 'Password lama wajib diisi untuk mengganti password.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak sesuai.',
            'password_confirmation.required' => 'Konfirmasi password baru wajib diisi.',
        ]);

        $validator->after(function ($validator) use ($request, $user, $wantsPasswordChange): void {
            if (
                $wantsPasswordChange
                && $request->filled('current_password')
                && ! Hash::check((string) $request->input('current_password'), (string) $user->password)
            ) {
                $validator->errors()->add('current_password', 'Password lama tidak sesuai.');
            }
        });

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput($request->except(['current_password', 'password', 'password_confirmation']));
        }

        $validated = $validator->validated();

        $data = [
            'name' => $validated['name'],
            'username' => $validated['username'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        DB::transaction(function () use ($user, $data): void {
            $user->update($data);

            if ($user->petugas) {
                $user->petugas->update(['nama_petugas' => $data['name']]);
            }
        });

        return redirect()->route('profil.index')->with('success', 'Perubahan profil berhasil disimpan.');
    }
}

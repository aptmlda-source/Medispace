@extends('layouts.dashboard')

@section('title', 'Profil Saya')

@section('content')
@php
$roleAccessLabel = match ($user->role) {
'admin' => 'Admin UKS',
'petugas' => 'Petugas UKS',
'siswa' => 'Siswa',
default => ucfirst((string) $user->role),
};

$identityLabel = $user->petugas
? 'ID Petugas'
: ($user->siswa ? 'NIS / Kode Siswa' : 'ID Akun');
@endphp

<div class="mb-6">
    <h1 class="text-3xl font-medium tracking-tight text-brand sm:text-4xl">Profil Saya</h1>
    <p class="mt-1.5 text-sm text-brand-muted">Kelola informasi akun dan password.</p>
</div>

<div class="max-w-4xl">
    <section class="rounded-3xl border border-brand/10 bg-white p-6 sm:p-8">
        <form id="profile-form" action="{{ route('profil.update') }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <h2 class="text-xl font-medium text-brand">Informasi Akun</h2>
                <p class="mt-1 text-xs text-brand-muted sm:text-sm">Nama lengkap dan username dapat diperbarui. Peran akses dan ID bersifat tetap.</p>
            </div>

            <div>
                <label for="input-name" class="block text-xs font-medium text-brand">Nama Lengkap</label>
                <input id="input-name"
                    type="text"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    data-original="{{ $user->name }}"
                    required
                    maxlength="255"
                    autocomplete="name"
                    class="mt-2 w-full rounded-xl border border-brand/10 bg-brand-bg px-4 py-3 text-sm text-brand-muted outline-none transition focus:border-brand focus:bg-white focus:text-brand">
            </div>

            <div>
                <label for="input-username" class="block text-xs font-medium text-brand">Username</label>
                <input id="input-username"
                    type="text"
                    name="username"
                    value="{{ old('username', $user->username) }}"
                    data-original="{{ $user->username }}"
                    required
                    minlength="3"
                    maxlength="50"
                    autocomplete="username"
                    class="mt-2 w-full rounded-xl border border-brand/10 bg-brand-bg px-4 py-3 text-sm text-brand-muted outline-none transition focus:border-brand focus:bg-white focus:text-brand">
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="input-role" class="block text-xs font-medium text-brand">Peran Akses</label>
                    <input id="input-role"
                        type="text"
                        value="{{ $roleAccessLabel }}"
                        data-original="{{ $roleAccessLabel }}"
                        readonly
                        tabindex="-1"
                        class="mt-2 w-full cursor-not-allowed rounded-xl border border-brand/10 bg-brand-bg px-4 py-3 text-sm text-brand-muted outline-none">
                </div>

                <div>
                    <label for="input-kode" class="block text-xs font-medium text-brand">{{ $identityLabel }}</label>
                    <input id="input-kode"
                        type="text"
                        value="{{ $kodeIdentitas }}"
                        data-original="{{ $kodeIdentitas }}"
                        readonly
                        tabindex="-1"
                        class="mt-2 w-full cursor-not-allowed rounded-xl border border-brand/10 bg-brand-bg px-4 py-3 text-sm text-brand-muted outline-none">
                </div>
            </div>

            <p class="text-xs text-brand-muted">
                {{ $user->petugas
                    ? 'ID petugas dan peran akses bersifat tetap. Perubahannya dikelola oleh admin yang berwenang.'
                    : ($user->siswa
                        ? 'NIS dan peran akses bersifat tetap. Data identitas siswa dikelola melalui Data Siswa.'
                        : 'Peran akses bersifat tetap dan dikelola oleh admin yang berwenang.') }}
            </p>

            <div class="border-t border-brand/10 pt-6">
                <h2 class="text-xl font-medium text-brand">Pengaturan Password</h2>
                <p class="mt-1 text-xs text-brand-muted sm:text-sm">Kosongkan seluruh kolom password jika tidak ingin mengganti password. Password lama wajib diisi untuk mengganti password.</p>
            </div>

            <div>
                <label for="input-current-password" class="block text-xs font-medium text-brand">Password Lama</label>
                <input id="input-current-password"
                    type="password"
                    name="current_password"
                    autocomplete="current-password"
                    placeholder="Masukkan password saat ini"
                    class="mt-2 w-full rounded-xl border border-brand/10 bg-brand-bg px-4 py-3 text-sm text-brand-muted outline-none transition focus:border-brand focus:bg-white focus:text-brand">
                @error('current_password')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="input-password" class="block text-xs font-medium text-brand">Password Baru</label>
                    <input id="input-password"
                        type="password"
                        name="password"
                        minlength="8"
                        autocomplete="new-password"
                        placeholder="Minimal 8 karakter"
                        class="mt-2 w-full rounded-xl border border-brand/10 bg-brand-bg px-4 py-3 text-sm text-brand-muted outline-none transition focus:border-brand focus:bg-white focus:text-brand">
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="input-password-confirmation" class="block text-xs font-medium text-brand">Konfirmasi Password Baru</label>
                    <input id="input-password-confirmation"
                        type="password"
                        name="password_confirmation"
                        minlength="8"
                        autocomplete="new-password"
                        placeholder="Ulangi password baru"
                        class="mt-2 w-full rounded-xl border border-brand/10 bg-brand-bg px-4 py-3 text-sm text-brand-muted outline-none transition focus:border-brand focus:bg-white focus:text-brand">
                    @error('password_confirmation')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex flex-wrap justify-end gap-3 border-t border-brand/10 pt-6">
                <button type="button"
                    id="btn-batalkan-profil"
                    class="rounded-full border border-brand/15 bg-white px-6 py-2.5 text-xs font-medium text-brand transition hover:bg-brand-bg">
                    Batalkan
                </button>
                <button type="submit"
                    class="rounded-full bg-brand px-6 py-2.5 text-xs font-medium text-white transition hover:bg-emerald-800">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </section>
</div>
<script>
    (() => {
        const form = document.getElementById('profile-form');
        const cancelButton = document.getElementById('btn-batalkan-profil');

        cancelButton?.addEventListener('click', () => {
            form.querySelectorAll('input').forEach((input) => {
                if (input.name === '_token' || input.name === '_method') return;

                if (input.type === 'password') {
                    input.value = '';
                    return;
                }

                if (input.dataset.original !== undefined) {
                    input.value = input.dataset.original;
                }
            });
        });
    })();
</script>
@endsection
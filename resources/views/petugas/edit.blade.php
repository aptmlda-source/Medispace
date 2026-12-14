@extends('layouts.dashboard')
@section('title', 'Edit Petugas')

@section('content')
<div class="mb-6">
    <a href="{{ route('petugas.index') }}" class="text-xs font-medium text-brand">&larr; Kembali ke Data Petugas</a>
    <h1 class="mt-2 text-2xl font-bold text-brand">Edit Petugas</h1>
</div>

<div class="max-w-xl rounded-3xl bg-white p-6">
    <form action="{{ route('petugas.update', $petugas->id_petugas) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')
        <div>
            <label for="nama_petugas" class="block text-xs font-medium text-brand">Nama Petugas</label>
            <input type="text" id="nama_petugas" name="nama_petugas" value="{{ old('nama_petugas', $petugas->nama_petugas) }}" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
        </div>
        <div>
            <label for="username" class="block text-xs font-medium text-brand">Username</label>
            <input type="text" id="username" name="username" value="{{ old('username', $petugas->user?->username) }}" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
        </div>
        <div>
            <label for="email" class="block text-xs font-medium text-brand">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $petugas->user?->email) }}" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
        </div>
        <div>
            <label for="password" class="block text-xs font-medium text-brand">Password Baru (Opsional)</label>
            <input type="password" id="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah" class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
        </div>
        <div>
            <label for="role" class="block text-xs font-medium text-brand">Peran</label>
            <select id="role" name="role" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
                <option value="petugas" @selected(old('role', $petugas->user?->role) === 'petugas')>Petugas UKS</option>
                <option value="admin" @selected(old('role', $petugas->user?->role) === 'admin')>Admin</option>
            </select>
        </div>
        <button type="submit" class="rounded-full bg-brand px-6 py-3 text-sm font-medium text-white">Perbarui Petugas</button>
    </form>
</div>
@endsection

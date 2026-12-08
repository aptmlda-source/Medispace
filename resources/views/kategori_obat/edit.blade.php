@extends('layouts.dashboard')
@section('title', 'Edit Kategori Obat')

@section('content')
<div class="mb-6">
    <a href="{{ route('kategori_obat.index') }}" class="text-xs font-medium text-brand">&larr; Kembali ke Kategori Obat</a>
    <h1 class="mt-2 text-2xl font-bold text-brand">Edit Kategori Obat</h1>
</div>

<div class="max-w-xl rounded-3xl bg-white p-6">
    <form action="{{ route('kategori_obat.update', $kategori->id_kategori) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')
        <div>
            <label for="nama_kategori" class="block text-xs font-medium text-brand">Nama Kategori</label>
            <input type="text" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
        </div>
        <div>
            <label for="deskripsi" class="block text-xs font-medium text-brand">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="3" class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
        </div>
        <button type="submit" class="rounded-full bg-brand px-6 py-3 text-sm font-medium text-white">Perbarui Kategori</button>
    </form>
</div>
@endsection

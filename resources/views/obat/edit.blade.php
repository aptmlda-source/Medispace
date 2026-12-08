@extends('layouts.dashboard')
@section('title', 'Edit Obat')

@section('content')
<div class="mb-6">
    <a href="{{ route('obat.index') }}" class="text-xs font-medium text-brand">&larr; Kembali ke Data Obat</a>
    <h1 class="mt-2 text-2xl font-bold text-brand">Edit Obat</h1>
</div>

<div class="max-w-xl rounded-3xl bg-white p-6">
    <form action="{{ route('obat.update', $obat->id_obat) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')
        <div>
            <label for="nama_obat" class="block text-xs font-medium text-brand">Nama Obat</label>
            <input type="text" id="nama_obat" name="nama_obat" value="{{ old('nama_obat', $obat->nama_obat) }}" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="id_kategori" class="block text-xs font-medium text-brand">Kategori</label>
                <select id="id_kategori" name="id_kategori" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
                    @foreach ($kategori as $item)
                        <option value="{{ $item->id_kategori }}" @selected(old('id_kategori', $obat->id_kategori) == $item->id_kategori)>{{ $item->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="satuan" class="block text-xs font-medium text-brand">Satuan</label>
                <input type="text" id="satuan" name="satuan" value="{{ old('satuan', $obat->satuan) }}" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
            </div>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="stok_obat" class="block text-xs font-medium text-brand">Stok Obat</label>
                <input type="number" id="stok_obat" name="stok_obat" min="0" value="{{ old('stok_obat', $obat->stok_obat) }}" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
            </div>
            <div>
                <label for="stok_minimum" class="block text-xs font-medium text-brand">Stok Minimum</label>
                <input type="number" id="stok_minimum" name="stok_minimum" min="0" value="{{ old('stok_minimum', $obat->stok_minimum) }}" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
            </div>
        </div>
        <div>
            <label for="expired_date" class="block text-xs font-medium text-brand">Tanggal Kedaluwarsa</label>
            <input type="date" id="expired_date" name="expired_date" value="{{ old('expired_date', $obat->expired_date) }}" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
        </div>
        <div>
            <label for="deskripsi" class="block text-xs font-medium text-brand">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="3" class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">{{ old('deskripsi', $obat->deskripsi) }}</textarea>
        </div>
        <button type="submit" class="rounded-full bg-brand px-6 py-3 text-sm font-medium text-white">Perbarui Obat</button>
    </form>
</div>
@endsection

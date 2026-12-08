@extends('layouts.dashboard')
@section('title', 'Edit Obat Masuk')

@section('content')
<div class="mb-6">
    <a href="{{ route('obat_masuk.index') }}" class="text-xs font-medium text-brand">&larr; Kembali ke Obat Masuk</a>
    <h1 class="mt-2 text-2xl font-bold text-brand">Edit Obat Masuk</h1>
</div>

<div class="max-w-xl rounded-3xl bg-white p-6">
    <form action="{{ route('obat_masuk.update', $obatMasuk->id_obat_masuk) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')
        <div>
            <label for="id_obat" class="block text-xs font-medium text-brand">Obat</label>
            <select id="id_obat" name="id_obat" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
                @foreach ($obat as $item)
                    <option value="{{ $item->id_obat }}" @selected(old('id_obat', $obatMasuk->id_obat) == $item->id_obat)>
                        {{ $item->nama_obat }} (Stok: {{ $item->stok_obat }} {{ $item->satuan }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="id_petugas" class="block text-xs font-medium text-brand">Petugas UKS</label>
            <select id="id_petugas" name="id_petugas" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
                @foreach ($petugas as $item)
                    <option value="{{ $item->id_petugas }}" @selected(old('id_petugas', $obatMasuk->id_petugas) == $item->id_petugas)>{{ $item->nama_petugas }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="tanggal_masuk" class="block text-xs font-medium text-brand">Tanggal Masuk</label>
                <input type="date" id="tanggal_masuk" name="tanggal_masuk" value="{{ old('tanggal_masuk', $obatMasuk->tanggal_masuk) }}" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
            </div>
            <div>
                <label for="jumlah" class="block text-xs font-medium text-brand">Jumlah Masuk</label>
                <input type="number" min="1" id="jumlah" name="jumlah" value="{{ old('jumlah', $obatMasuk->jumlah) }}" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
            </div>
        </div>

        <div>
            <label for="sumber_obat" class="block text-xs font-medium text-brand">Sumber Obat</label>
            <input type="text" id="sumber_obat" name="sumber_obat" value="{{ old('sumber_obat', $obatMasuk->sumber_obat) }}" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
        </div>

        <div>
            <label for="deskripsi" class="block text-xs font-medium text-brand">Deskripsi (Opsional)</label>
            <textarea id="deskripsi" name="deskripsi" rows="3" class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">{{ old('deskripsi', $obatMasuk->deskripsi) }}</textarea>
        </div>

        <button type="submit" class="rounded-full bg-brand px-6 py-3 text-sm font-medium text-white">Perbarui Obat Masuk</button>
    </form>
</div>
@endsection

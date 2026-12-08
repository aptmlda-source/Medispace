@extends('layouts.dashboard')
@section('title', 'Edit Obat Diberikan')

@section('content')
<div class="mb-6">
    <a href="{{ route('obat_diberikan.index') }}" class="text-xs font-medium text-brand">&larr; Kembali ke Obat Diberikan</a>
    <h1 class="mt-2 text-2xl font-bold text-brand">Edit Obat Diberikan</h1>
</div>

<div class="max-w-xl rounded-3xl bg-white p-6">
    <form action="{{ route('obat_diberikan.update', $obatDiberikan->id_obat_diberikan) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')
        <div>
            <label for="id_kunjungan" class="block text-xs font-medium text-brand">Kunjungan Siswa</label>
            <select id="id_kunjungan" name="id_kunjungan" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
                @foreach ($kunjungan as $item)
                    <option value="{{ $item->id_kunjungan }}" @selected(old('id_kunjungan', $obatDiberikan->id_kunjungan) == $item->id_kunjungan)>
                        {{ $item->id_kunjungan }} - {{ $item->siswa->nama_siswa ?? '-' }} ({{ $item->tanggal_kunjungan }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="id_obat" class="block text-xs font-medium text-brand">Obat</label>
            <select id="id_obat" name="id_obat" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
                @foreach ($obat as $item)
                    <option value="{{ $item->id_obat }}" @selected(old('id_obat', $obatDiberikan->id_obat) == $item->id_obat)>
                        {{ $item->nama_obat }} (Stok: {{ $item->stok_obat }} {{ $item->satuan }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="jumlah" class="block text-xs font-medium text-brand">Jumlah Diberikan</label>
            <input type="number" min="1" id="jumlah" name="jumlah" value="{{ old('jumlah', $obatDiberikan->jumlah) }}" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
        </div>

        <div>
            <label for="aturan_pemberian" class="block text-xs font-medium text-brand">Aturan Pemberian <span class="font-normal text-brand-muted">(opsional)</span></label>
            <input type="text" id="aturan_pemberian" name="aturan_pemberian" value="{{ old('aturan_pemberian', $obatDiberikan->aturan_pemberian) }}" class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
        </div>

        <button type="submit" class="rounded-full bg-brand px-6 py-3 text-sm font-medium text-white">Perbarui Obat Diberikan</button>
    </form>
</div>
@endsection

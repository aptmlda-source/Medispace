@extends('layouts.dashboard')
@section('title', 'Berikan Obat')

@section('content')
<div class="mb-6">
    <a href="{{ route('obat_diberikan.index') }}" class="text-xs font-medium text-brand">&larr; Kembali ke Obat Diberikan</a>
    <h1 class="mt-2 text-2xl font-bold text-brand">Berikan Obat ke Siswa</h1>
</div>

<div class="max-w-xl rounded-3xl bg-white p-6">
    <form action="{{ route('obat_diberikan.store') }}" method="POST" class="space-y-5">
        @csrf
        <div>
            <label for="id_kunjungan" class="block text-xs font-medium text-brand">Kunjungan Siswa</label>
            <select id="id_kunjungan" name="id_kunjungan" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
                <option value="">Pilih Kunjungan</option>
                @foreach ($kunjungan as $item)
                    <option value="{{ $item->id_kunjungan }}" @selected(old('id_kunjungan', $selectedKunjunganId) == $item->id_kunjungan)>
                        {{ $item->id_kunjungan }} - {{ $item->siswa->nama_siswa ?? '-' }} ({{ $item->tanggal_kunjungan }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="id_obat" class="block text-xs font-medium text-brand">Obat</label>
            <select id="id_obat" name="id_obat" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
                <option value="">Pilih Obat</option>
                @foreach ($obat as $item)
                    <option value="{{ $item->id_obat }}" @selected(old('id_obat') == $item->id_obat)>
                        {{ $item->nama_obat }} (Stok: {{ $item->stok_obat }} {{ $item->satuan }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="jumlah" class="block text-xs font-medium text-brand">Jumlah Diberikan</label>
            <input type="number" min="1" id="jumlah" name="jumlah" value="{{ old('jumlah', 1) }}" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
        </div>

        <div>
            <label for="aturan_pemberian" class="block text-xs font-medium text-brand">Aturan Pemberian <span class="font-normal text-brand-muted">(opsional)</span></label>
            <input type="text" id="aturan_pemberian" name="aturan_pemberian" value="{{ old('aturan_pemberian') }}" placeholder="Contoh: 3x1 sesudah makan" class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
        </div>

        <button type="submit" class="rounded-full bg-brand px-6 py-3 text-sm font-medium text-white">Simpan &amp; Kurangi Stok</button>
    </form>
</div>
@endsection

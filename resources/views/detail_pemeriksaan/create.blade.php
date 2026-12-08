@extends('layouts.dashboard')
@section('title', 'Tambah Pemeriksaan')

@section('content')
<div class="mb-6">
    <a href="{{ route('detail_pemeriksaan.index') }}" class="text-xs font-medium text-brand">&larr; Kembali ke Detail Pemeriksaan</a>
    <h1 class="mt-2 text-2xl font-bold text-brand">Tambah Pemeriksaan</h1>
</div>

<div class="max-w-xl rounded-3xl bg-white p-6">
    <form action="{{ route('detail_pemeriksaan.store') }}" method="POST" class="space-y-5">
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
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="suhu_tubuh" class="block text-xs font-medium text-brand">Suhu Tubuh (°C)</label>
                <input type="number" step="0.1" id="suhu_tubuh" name="suhu_tubuh" value="{{ old('suhu_tubuh', '36.5') }}" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
            </div>
            <div>
                <label for="tekanan_darah" class="block text-xs font-medium text-brand">Tekanan Darah</label>
                <input type="text" id="tekanan_darah" name="tekanan_darah" value="{{ old('tekanan_darah', '110/70') }}" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
            </div>
        </div>
        <div>
            <label for="kondisi_siswa" class="block text-xs font-medium text-brand">Kondisi Siswa</label>
            <textarea id="kondisi_siswa" name="kondisi_siswa" rows="3" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">{{ old('kondisi_siswa') }}</textarea>
        </div>
        <div>
            <label for="tindakan" class="block text-xs font-medium text-brand">Tindakan</label>
            <textarea id="tindakan" name="tindakan" rows="3" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">{{ old('tindakan') }}</textarea>
        </div>
        <div>
            <label for="catatan" class="block text-xs font-medium text-brand">Catatan (Opsional)</label>
            <textarea id="catatan" name="catatan" rows="2" class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">{{ old('catatan') }}</textarea>
        </div>
        <button type="submit" class="rounded-full bg-brand px-6 py-3 text-sm font-medium text-white">Simpan Pemeriksaan</button>
    </form>
</div>
@endsection

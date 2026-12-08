@extends('layouts.dashboard')
@section('title', 'Edit Pemeriksaan')

@section('content')
<div class="mb-6">
    <a href="{{ route('detail_pemeriksaan.index') }}" class="text-xs font-medium text-brand">&larr; Kembali ke Detail Pemeriksaan</a>
    <h1 class="mt-2 text-2xl font-bold text-brand">Edit Pemeriksaan</h1>
</div>

<div class="grid items-start gap-6 lg:grid-cols-2">
<div class="rounded-3xl bg-white p-6">
    <form action="{{ route('detail_pemeriksaan.update', $pemeriksaan->id_detail) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')
        <div>
            <label for="id_kunjungan" class="block text-xs font-medium text-brand">Kunjungan Siswa</label>
            <select id="id_kunjungan" name="id_kunjungan" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
                @foreach ($kunjungan as $item)
                    <option value="{{ $item->id_kunjungan }}" @selected(old('id_kunjungan', $pemeriksaan->id_kunjungan) == $item->id_kunjungan)>
                        {{ $item->id_kunjungan }} - {{ $item->siswa->nama_siswa ?? '-' }} ({{ $item->tanggal_kunjungan }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="suhu_tubuh" class="block text-xs font-medium text-brand">Suhu Tubuh (°C)</label>
                <input type="number" step="0.1" id="suhu_tubuh" name="suhu_tubuh" value="{{ old('suhu_tubuh', $pemeriksaan->suhu_tubuh) }}" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
            </div>
            <div>
                <label for="tekanan_darah" class="block text-xs font-medium text-brand">Tekanan Darah</label>
                <input type="text" id="tekanan_darah" name="tekanan_darah" value="{{ old('tekanan_darah', $pemeriksaan->tekanan_darah) }}" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
            </div>
        </div>
        <div>
            <label for="kondisi_siswa" class="block text-xs font-medium text-brand">Kondisi Siswa</label>
            <textarea id="kondisi_siswa" name="kondisi_siswa" rows="3" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">{{ old('kondisi_siswa', $pemeriksaan->kondisi_siswa) }}</textarea>
        </div>
        <div>
            <label for="tindakan" class="block text-xs font-medium text-brand">Tindakan</label>
            <textarea id="tindakan" name="tindakan" rows="3" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">{{ old('tindakan', $pemeriksaan->tindakan) }}</textarea>
        </div>
        <div>
            <label for="catatan" class="block text-xs font-medium text-brand">Catatan (Opsional)</label>
            <textarea id="catatan" name="catatan" rows="2" class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">{{ old('catatan', $pemeriksaan->catatan) }}</textarea>
        </div>
        <button type="submit" class="rounded-full bg-brand px-6 py-3 text-sm font-medium text-white">Perbarui Pemeriksaan</button>
    </form>
</div>

<div class="rounded-3xl bg-white p-6">
    <h2 class="text-lg font-bold text-brand">Obat Diberikan</h2>
    <form action="{{ route('obat_diberikan.store') }}" method="POST" class="mt-4 space-y-4">
        @csrf
        <input type="hidden" name="id_kunjungan" value="{{ $pemeriksaan->id_kunjungan }}">
        <input type="hidden" name="redirect_to" value="pemeriksaan">
        <div>
            <label for="id_obat" class="block text-xs font-medium text-brand">Pilih Obat</label>
            <select id="id_obat" name="id_obat" required class="mt-1.5 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2.5 text-sm outline-none focus:border-brand">
                <option value="">Pilih Obat</option>
                @foreach ($obats as $obat)
                    <option value="{{ $obat->id_obat }}" @selected(old('id_obat') == $obat->id_obat)>
                        {{ $obat->nama_obat }} (Stok: {{ $obat->stok_obat }} {{ $obat->satuan }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="jumlah" class="block text-xs font-medium text-brand">Jumlah</label>
                <input type="number" min="1" id="jumlah" name="jumlah" value="{{ old('jumlah', 1) }}" required class="mt-1.5 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2.5 text-sm outline-none focus:border-brand">
            </div>
            <div>
                <label for="aturan_pemberian" class="block text-xs font-medium text-brand">Aturan Pemberian <span class="font-normal text-brand-muted">(opsional)</span></label>
                <input type="text" id="aturan_pemberian" name="aturan_pemberian" value="{{ old('aturan_pemberian') }}" placeholder="Contoh: 3x1 sesudah makan" class="mt-1.5 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2.5 text-sm outline-none focus:border-brand">
            </div>
        </div>
        <button type="submit" class="rounded-full bg-brand px-5 py-2.5 text-sm font-medium text-white">Simpan Obat &amp; Kurangi Stok</button>
    </form>

    <div class="mt-6 space-y-2">
        <p class="text-xs font-bold uppercase text-brand">Daftar Obat Diberikan</p>
        @forelse ($pemeriksaan->kunjungan?->daftarObat ?? [] as $obat)
            <div class="flex items-center justify-between rounded-2xl bg-brand-bg px-4 py-3 text-sm">
                <div>
                    <p class="font-medium text-brand">{{ $obat->nama_obat }} ({{ $obat->pivot->jumlah }} {{ $obat->satuan }})</p>
                    @if ($obat->pivot->aturan_pemberian)
                        <p class="text-xs">{{ $obat->pivot->aturan_pemberian }}</p>
                    @endif
                </div>
                <form action="{{ route('obat_diberikan.destroy', $obat->pivot->id_obat_diberikan) }}" method="POST" onsubmit="return confirm('Batalkan pemberian obat ini? Stok akan dikembalikan.')">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="redirect_to" value="pemeriksaan">
                    <button type="submit" class="rounded-full bg-red-50 px-3 py-1 text-xs font-medium text-red-700">Batalkan</button>
                </form>
            </div>
        @empty
            <p class="rounded-2xl bg-brand-bg px-4 py-3 text-xs">Belum ada obat yang diberikan untuk kunjungan ini.</p>
        @endforelse
    </div>
</div>
</div>
@endsection

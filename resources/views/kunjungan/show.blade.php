@extends('layouts.dashboard')
@section('title', 'Penanganan Kunjungan')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <a href="{{ route('kunjungan.index') }}" class="text-xs font-medium text-brand">&larr; Kembali ke Data Kunjungan</a>
        <h1 class="mt-2 text-2xl font-bold text-brand">Penanganan Kunjungan {{ $kunjungan->id_kunjungan }}</h1>
    </div>
</div>

{{-- INFORMASI KUNJUNGAN --}}
<div class="mb-6 rounded-3xl bg-white p-6">
    <h2 class="text-lg font-bold text-brand">1. Data Kunjungan Siswa</h2>
    <div class="mt-4 grid gap-4 text-sm sm:grid-cols-4">
        <div>
            <p class="text-xs">Siswa</p>
            <p class="font-medium text-brand">{{ $kunjungan->siswa->nama_siswa ?? '-' }} ({{ $kunjungan->siswa->nis ?? '-' }})</p>
        </div>
        <div>
            <p class="text-xs">Kelas / Rayon</p>
            <p class="font-medium text-brand">{{ $kunjungan->siswa->kelas->nama_kelas ?? '-' }} · {{ $kunjungan->siswa->rayon->nama_rayon ?? '-' }}</p>
        </div>
        <div>
            <p class="text-xs">Tanggal &amp; Waktu</p>
            <p class="font-medium text-brand">{{ $kunjungan->tanggal_kunjungan }} {{ $kunjungan->waktu_kunjungan }}</p>
        </div>
        <div>
            <p class="text-xs">Petugas</p>
            <p class="font-medium text-brand">{{ $kunjungan->petugas->nama_petugas ?? '-' }}</p>
        </div>
    </div>
    <div class="mt-4 rounded-2xl bg-brand-bg p-4 text-sm">
        <p class="text-xs font-bold uppercase text-brand">Keluhan</p>
        <p class="mt-1">{{ $kunjungan->keluhan }}</p>
    </div>
</div>

<div class="grid gap-6 lg:grid-cols-2">
    {{-- STEP 2: PEMERIKSAAN SISWA --}}
    <div class="rounded-3xl bg-white p-6">
        <h2 class="text-lg font-bold text-brand">2. Pemeriksaan Siswa</h2>
        @if ($kunjungan->detailPemeriksaan)
            <div class="mt-4 space-y-3 rounded-2xl bg-brand-bg p-4 text-sm">
                <p><strong>Suhu Tubuh:</strong> {{ $kunjungan->detailPemeriksaan->suhu_tubuh }} °C</p>
                <p><strong>Tekanan Darah:</strong> {{ $kunjungan->detailPemeriksaan->tekanan_darah }}</p>
                <p><strong>Kondisi Siswa:</strong> {{ $kunjungan->detailPemeriksaan->kondisi_siswa }}</p>
                <p><strong>Tindakan:</strong> {{ $kunjungan->detailPemeriksaan->tindakan }}</p>
                <p><strong>Catatan:</strong> {{ $kunjungan->detailPemeriksaan->catatan ?: '-' }}</p>
                <a href="{{ route('detail_pemeriksaan.edit', $kunjungan->detailPemeriksaan->id_detail) }}" class="inline-block rounded-full bg-brand-mint px-4 py-1.5 text-xs font-medium text-brand">Edit Pemeriksaan</a>
            </div>
        @else
            <form action="{{ route('detail_pemeriksaan.store') }}" method="POST" class="mt-4 space-y-4">
                @csrf
                <input type="hidden" name="id_kunjungan" value="{{ $kunjungan->id_kunjungan }}">
                <input type="hidden" name="redirect_to" value="kunjungan">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="suhu_tubuh" class="block text-xs font-medium text-brand">Suhu Tubuh (°C)</label>
                        <input type="number" step="0.1" id="suhu_tubuh" name="suhu_tubuh" value="{{ old('suhu_tubuh', '36.5') }}" required class="mt-1.5 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2.5 text-sm outline-none focus:border-brand">
                    </div>
                    <div>
                        <label for="tekanan_darah" class="block text-xs font-medium text-brand">Tekanan Darah</label>
                        <input type="text" id="tekanan_darah" name="tekanan_darah" value="{{ old('tekanan_darah', '110/70') }}" required class="mt-1.5 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2.5 text-sm outline-none focus:border-brand">
                    </div>
                </div>
                <div>
                    <label for="kondisi_siswa" class="block text-xs font-medium text-brand">Kondisi Siswa</label>
                    <textarea id="kondisi_siswa" name="kondisi_siswa" rows="2" required class="mt-1.5 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2.5 text-sm outline-none focus:border-brand">{{ old('kondisi_siswa') }}</textarea>
                </div>
                <div>
                    <label for="tindakan" class="block text-xs font-medium text-brand">Tindakan</label>
                    <textarea id="tindakan" name="tindakan" rows="2" required class="mt-1.5 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2.5 text-sm outline-none focus:border-brand">{{ old('tindakan') }}</textarea>
                </div>
                <div>
                    <label for="catatan" class="block text-xs font-medium text-brand">Catatan (Opsional)</label>
                    <textarea id="catatan" name="catatan" rows="2" class="mt-1.5 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2.5 text-sm outline-none focus:border-brand">{{ old('catatan') }}</textarea>
                </div>
                <button type="submit" class="rounded-full bg-brand px-5 py-2.5 text-sm font-medium text-white">Simpan Detail Pemeriksaan</button>
            </form>
        @endif
    </div>

    {{-- STEP 3: PEMBERIAN OBAT (JUNCTION TABLE) --}}
    <div class="rounded-3xl bg-white p-6">
        <h2 class="text-lg font-bold text-brand">3. Obat Diberikan (Jika Perlu)</h2>
        <form action="{{ route('obat_diberikan.store') }}" method="POST" class="mt-4 space-y-4">
            @csrf
            <input type="hidden" name="id_kunjungan" value="{{ $kunjungan->id_kunjungan }}">
            <input type="hidden" name="redirect_to" value="kunjungan">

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
            @forelse ($kunjungan->daftarObat as $obat)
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
                        <input type="hidden" name="redirect_to" value="kunjungan">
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

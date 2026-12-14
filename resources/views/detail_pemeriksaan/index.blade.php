@extends('layouts.dashboard')
@section('title', 'Detail Pemeriksaan')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-brand">Detail Pemeriksaan</h1>
        <p class="text-sm">Riwayat hasil pemeriksaan medis siswa.</p>
    </div>
    <a href="{{ route('detail_pemeriksaan.create') }}" class="inline-flex items-center gap-2 rounded-full bg-brand px-5 py-2.5 text-sm font-medium text-white">
        <i data-lucide="plus" class="h-4 w-4"></i> Tambah Pemeriksaan
    </a>
</div>

<div class="rounded-3xl bg-white p-6">
    <form method="GET" action="{{ route('detail_pemeriksaan.index') }}" class="mb-5 flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama siswa, kondisi, atau tindakan..." class="w-full max-w-xs rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2 text-sm outline-none focus:border-brand">
        <select name="direction" class="rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2 text-sm outline-none">
            <option value="desc" @selected($direction === 'desc')>Terbaru</option>
            <option value="asc" @selected($direction === 'asc')>Terlama</option>
        </select>
        <button type="submit" class="rounded-full bg-brand-mint px-5 py-2 text-sm font-medium text-brand">Cari</button>
    </form>

    <div class="overflow-x-auto">
        <table class="datatable w-full text-left text-sm">
            <thead>
                <tr class="border-b border-brand/10 text-xs uppercase text-brand">
                    <th class="py-3 px-3">No</th>
                    <th class="py-3 px-3">Siswa</th>
                    <th class="py-3 px-3">Suhu &amp; Tensi</th>
                    <th class="py-3 px-3">Kondisi</th>
                    <th class="py-3 px-3">Tindakan</th>
                    <th class="py-3 px-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pemeriksaan as $index => $item)
                    <tr class="border-b border-brand/5">
                        <td class="py-3 px-3">{{ $index + 1 }}</td>
                        <td class="py-3 px-3 font-medium text-brand">{{ $item->kunjungan->siswa->nama_siswa ?? '-' }}<br><span class="text-xs font-normal text-brand-muted">{{ $item->kunjungan->tanggal_kunjungan ?? '' }}</span></td>
                        <td class="py-3 px-3">{{ $item->suhu_tubuh }} °C · {{ $item->tekanan_darah }}</td>
                        <td class="py-3 px-3">{{ \Illuminate\Support\Str::limit($item->kondisi_siswa, 35) }}</td>
                        <td class="py-3 px-3">{{ \Illuminate\Support\Str::limit($item->tindakan, 35) }}</td>
                        <td class="py-3 px-3 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('detail_pemeriksaan.show', $item->id_detail) }}" class="rounded-full bg-brand px-3.5 py-1.5 text-xs font-medium text-white">Detail</a>
                                <a href="{{ route('detail_pemeriksaan.edit', $item->id_detail) }}" class="rounded-full bg-brand-mint px-3.5 py-1.5 text-xs font-medium text-brand">Beri Obat</a>
                                <form action="{{ route('detail_pemeriksaan.destroy', $item->id_detail) }}" method="POST" onsubmit="return confirm('Hapus data pemeriksaan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-full bg-red-50 px-3.5 py-1.5 text-xs font-medium text-red-700">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

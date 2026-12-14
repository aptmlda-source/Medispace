@extends('layouts.dashboard')
@section('title', 'Data Kunjungan')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-brand">Data Kunjungan UKS</h1>
        <p class="text-sm">Lihat dan kelola kunjungan yang didaftarkan siswa, pemeriksaan medis, serta obat yang diberikan.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('export.kunjungan.pdf') }}" class="inline-flex items-center gap-1.5 rounded-full bg-white px-4 py-2.5 text-xs font-medium text-brand border border-brand/15">
            <i data-lucide="file-text" class="h-4 w-4"></i> Export PDF
        </a>
        <a href="{{ route('export.kunjungan.excel') }}" class="inline-flex items-center gap-1.5 rounded-full bg-brand-mint px-4 py-2.5 text-xs font-medium text-brand">
            <i data-lucide="file-spreadsheet" class="h-4 w-4"></i> Export Excel
        </a>
    </div>
</div>

<div class="rounded-3xl bg-white p-6">
    <form method="GET" action="{{ route('kunjungan.index') }}" class="mb-5 flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama siswa, NIS, atau keluhan..." class="w-full max-w-xs rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2 text-sm outline-none focus:border-brand">
        <select name="sort" class="rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2 text-sm outline-none">
            <option value="tanggal_kunjungan" @selected($sort === 'tanggal_kunjungan')>Urut Tanggal</option>
        </select>
        <select name="direction" class="rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2 text-sm outline-none">
            <option value="desc" @selected($direction === 'desc')>Terbaru</option>
            <option value="asc" @selected($direction === 'asc')>Terlama</option>
        </select>
        <button type="submit" class="rounded-full bg-brand-mint px-5 py-2 text-sm font-medium text-brand">Terapkan</button>
    </form>

    <div class="overflow-x-auto">
        <table class="datatable w-full text-left text-sm">
            <thead>
                <tr class="border-b border-brand/10 text-xs uppercase text-brand">
                    <th class="py-3 px-3">No</th>
                    <th class="py-3 px-3">Tanggal &amp; Waktu</th>
                    <th class="py-3 px-3">Siswa</th>
                    <th class="py-3 px-3">Petugas</th>
                    <th class="py-3 px-3">Keluhan</th>
                    <th class="py-3 px-3">Status Obat</th>
                    <th class="py-3 px-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($kunjungan as $index => $item)
                    <tr class="border-b border-brand/5">
                        <td class="py-3 px-3">{{ $index + 1 }}</td>
                        <td class="py-3 px-3">{{ $item->tanggal_kunjungan }}<br><span class="text-xs">{{ $item->waktu_kunjungan }}</span></td>
                        <td class="py-3 px-3 font-medium text-brand">{{ $item->siswa->nama_siswa ?? '-' }}<br><span class="text-xs font-normal text-brand-muted">{{ $item->siswa->kelas->nama_kelas ?? '-' }}</span></td>
                        <td class="py-3 px-3">{{ $item->petugas->nama_petugas ?? 'Menunggu petugas' }}</td>
                        <td class="py-3 px-3">{{ \Illuminate\Support\Str::limit($item->keluhan, 45) }}</td>
                        <td class="py-3 px-3">
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium {{ $item->status_obat === 'diberi' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $item->status_obat === 'diberi' ? 'Diberi' : 'Tidak Diberi' }}
                            </span>
                        </td>
                        <td class="py-3 px-3 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('kunjungan.show', $item->id_kunjungan) }}" class="rounded-full border border-brand/15 bg-white px-3.5 py-1.5 text-xs font-medium text-brand">Detail</a>
                                <a href="{{ $item->detailPemeriksaan ? route('detail_pemeriksaan.edit', $item->detailPemeriksaan->id_detail) : route('detail_pemeriksaan.create', ['id_kunjungan' => $item->id_kunjungan]) }}" class="rounded-full bg-brand px-3.5 py-1.5 text-xs font-medium text-white">Pemeriksaan</a>
                                <a href="{{ route('kunjungan.edit', $item->id_kunjungan) }}" class="rounded-full bg-brand-mint px-3.5 py-1.5 text-xs font-medium text-brand">Edit</a>
                                <form action="{{ route('kunjungan.destroy', $item->id_kunjungan) }}" method="POST" onsubmit="return confirm('Hapus data kunjungan ini?')">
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

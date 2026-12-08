@extends('layouts.dashboard')
@section('title', 'Obat Diberikan')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-brand">Obat Diberikan</h1>
        <p class="text-sm">Riwayat pemberian obat kepada siswa berdasarkan kunjungan.</p>
    </div>
    <a href="{{ route('obat_diberikan.create') }}" class="inline-flex items-center gap-2 rounded-full bg-brand px-5 py-2.5 text-sm font-medium text-white">
        <i data-lucide="plus" class="h-4 w-4"></i>Berikan Obat</a>
</div>

<div class="rounded-3xl bg-white p-6">
    <form method="GET" action="{{ route('obat_diberikan.index') }}" class="mb-5 flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama siswa, obat, atau aturan..." class="w-full max-w-xs rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2 text-sm outline-none focus:border-brand">
        <button type="submit" class="rounded-full bg-brand-mint px-5 py-2 text-sm font-medium text-brand">Cari</button>
    </form>

    <div class="overflow-x-auto">
        <table class="datatable w-full text-left text-sm">
            <thead>
                <tr class="border-b border-brand/10 text-xs uppercase text-brand">
                    <th class="py-3 px-3">No</th>
                    <th class="py-3 px-3">Siswa &amp; Kunjungan</th>
                    <th class="py-3 px-3">Nama Obat</th>
                    <th class="py-3 px-3">Jumlah</th>
                    <th class="py-3 px-3">Aturan Pemberian</th>
                    <th class="py-3 px-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($obatDiberikan as $index => $item)
                    <tr class="border-b border-brand/5">
                        <td class="py-3 px-3">{{ $index + 1 }}</td>
                        <td class="py-3 px-3 font-medium text-brand">{{ $item->kunjungan->siswa->nama_siswa ?? '-' }}<br><span class="text-xs font-normal text-brand-muted">{{ $item->kunjungan->tanggal_kunjungan ?? '' }}</span></td>
                        <td class="py-3 px-3">{{ $item->obat->nama_obat ?? '-' }}</td>
                        <td class="py-3 px-3">{{ $item->jumlah }} {{ $item->obat->satuan ?? '' }}</td>
                        <td class="py-3 px-3">{{ $item->aturan_pemberian ?: '—' }}</td>
                        <td class="py-3 px-3 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('obat_diberikan.edit', $item->id_obat_diberikan) }}" class="rounded-full bg-brand-mint px-3.5 py-1.5 text-xs font-medium text-brand">Edit</a>
                                <form action="{{ route('obat_diberikan.destroy', $item->id_obat_diberikan) }}" method="POST" onsubmit="return confirm('Hapus catatan ini? Stok obat akan dikembalikan.')">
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

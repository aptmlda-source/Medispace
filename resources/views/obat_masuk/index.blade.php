@extends('layouts.dashboard')
@section('title', 'Obat Masuk')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-brand">Obat Masuk</h1>
        <p class="text-sm">Catat penambahan persediaan obat dan sumber pengadaannya.</p>
    </div>
    <a href="{{ route('obat_masuk.create') }}" class="inline-flex items-center gap-2 rounded-full bg-brand px-5 py-2.5 text-sm font-medium text-white">
        <i data-lucide="plus" class="h-4 w-4"></i> Catat Obat Masuk
    </a>
</div>

<div class="rounded-3xl bg-white p-6">
    <form method="GET" action="{{ route('obat_masuk.index') }}" class="mb-5 flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama obat atau sumber..." class="w-full max-w-xs rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2 text-sm outline-none focus:border-brand">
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
                    <th class="py-3 px-3">Tanggal</th>
                    <th class="py-3 px-3">Nama Obat</th>
                    <th class="py-3 px-3">Jumlah</th>
                    <th class="py-3 px-3">Sumber Obat</th>
                    <th class="py-3 px-3">Petugas</th>
                    <th class="py-3 px-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($obatMasuk as $index => $item)
                    <tr class="border-b border-brand/5">
                        <td class="py-3 px-3">{{ $index + 1 }}</td>
                        <td class="py-3 px-3">{{ $item->tanggal_masuk }}</td>
                        <td class="py-3 px-3 font-medium text-brand">{{ $item->obat->nama_obat ?? '-' }}</td>
                        <td class="py-3 px-3">+{{ $item->jumlah }} {{ $item->obat->satuan ?? '' }}</td>
                        <td class="py-3 px-3">{{ $item->sumber_obat }}</td>
                        <td class="py-3 px-3">{{ $item->petugas->nama_petugas ?? '-' }}</td>
                        <td class="py-3 px-3 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('obat_masuk.edit', $item->id_obat_masuk) }}" class="rounded-full bg-brand-mint px-3.5 py-1.5 text-xs font-medium text-brand">Edit</a>
                                <form action="{{ route('obat_masuk.destroy', $item->id_obat_masuk) }}" method="POST" onsubmit="return confirm('Hapus catatan obat masuk ini? Stok akan dikurangi kembali.')">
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

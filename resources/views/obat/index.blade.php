@extends('layouts.dashboard')
@section('title', 'Data Obat')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-brand">Data Obat</h1>
        <p class="text-sm">Kelola daftar obat, stok, dan batas stok minimum UKS.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('export.obat.pdf') }}" class="inline-flex items-center gap-1.5 rounded-full bg-white px-4 py-2.5 text-xs font-medium text-brand border border-brand/15">
            <i data-lucide="file-text" class="h-4 w-4"></i> Export PDF
        </a>
        <a href="{{ route('export.obat.excel') }}" class="inline-flex items-center gap-1.5 rounded-full bg-brand-mint px-4 py-2.5 text-xs font-medium text-brand">
            <i data-lucide="file-spreadsheet" class="h-4 w-4"></i> Export Excel
        </a>
        <a href="{{ route('obat.create') }}" class="inline-flex items-center gap-2 rounded-full bg-brand px-5 py-2.5 text-sm font-medium text-white">
            <i data-lucide="plus" class="h-4 w-4"></i> Tambah Obat
        </a>
    </div>
</div>

<div class="rounded-3xl bg-white p-6">
    <form method="GET" action="{{ route('obat.index') }}" class="mb-5 flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama obat atau kategori..." class="w-full max-w-xs rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2 text-sm outline-none focus:border-brand">
        <select name="sort" class="rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2 text-sm outline-none">
            <option value="nama_obat" @selected($sort === 'nama_obat')>Urut Nama</option>
            <option value="stok_obat" @selected($sort === 'stok_obat')>Urut Stok</option>
            <option value="expired_date" @selected($sort === 'expired_date')>Urut Kedaluwarsa</option>
        </select>
        <button type="submit" class="rounded-full bg-brand-mint px-5 py-2 text-sm font-medium text-brand">Terapkan</button>
    </form>

    <div class="overflow-x-auto">
        <table class="datatable w-full text-left text-sm">
            <thead>
                <tr class="border-b border-brand/10 text-xs uppercase text-brand">
                    <th class="py-3 px-3">No</th>
                    <th class="py-3 px-3">Nama Obat</th>
                    <th class="py-3 px-3">Kategori</th>
                    <th class="py-3 px-3">Stok</th>
                    <th class="py-3 px-3">Minimum</th>
                    <th class="py-3 px-3">Kedaluwarsa</th>
                    <th class="py-3 px-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($obat as $index => $item)
                    <tr class="border-b border-brand/5">
                        <td class="py-3 px-3">{{ $index + 1 }}</td>
                        <td class="py-3 px-3 font-medium text-brand">{{ $item->nama_obat }}</td>
                        <td class="py-3 px-3">{{ $item->kategori->nama_kategori ?? '-' }}</td>
                        <td class="py-3 px-3">
                            <span class="rounded-full px-3 py-1 text-xs font-medium {{ $item->isStokMenipis() ? 'bg-amber-100 text-amber-800' : 'bg-brand-mint text-brand' }}">
                                {{ $item->stok_obat }} {{ $item->satuan }}
                            </span>
                        </td>
                        <td class="py-3 px-3">{{ $item->stok_minimum }} {{ $item->satuan }}</td>
                        <td class="py-3 px-3">{{ $item->expired_date }}</td>
                        <td class="py-3 px-3 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('obat.edit', $item->id_obat) }}" class="rounded-full bg-brand-mint px-3.5 py-1.5 text-xs font-medium text-brand">Edit</a>
                                <form action="{{ route('obat.destroy', $item->id_obat) }}" method="POST" onsubmit="return confirm('Hapus data obat ini?')">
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

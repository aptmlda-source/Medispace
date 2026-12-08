@extends('layouts.dashboard')
@section('title', 'Data Siswa')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-brand">{{ $kelasId ? 'Siswa Kelas '.($kelasTerpilih?->nama_kelas ?? '') : ($rayonId ? 'Siswa Rayon '.($rayonTerpilih?->nama_rayon ?? '') : 'Data Siswa') }}</h1>
        <p class="text-sm">{{ $kelasId ? 'Daftar siswa yang terdaftar di kelas ini.' : ($rayonId ? 'Daftar siswa yang terdaftar di rayon ini.' : 'Kelola data siswa beserta kelas dan rayon.') }}</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('export.siswa.pdf') }}" class="inline-flex items-center gap-1.5 rounded-full bg-white px-4 py-2.5 text-xs font-medium text-brand border border-brand/15">
            <i data-lucide="file-text" class="h-4 w-4"></i> Export PDF
        </a>
        <a href="{{ route('export.siswa.excel') }}" class="inline-flex items-center gap-1.5 rounded-full bg-brand-mint px-4 py-2.5 text-xs font-medium text-brand">
            <i data-lucide="file-spreadsheet" class="h-4 w-4"></i> Export Excel
        </a>
        <a href="{{ route('siswa.create') }}" class="inline-flex items-center gap-2 rounded-full bg-brand px-5 py-2.5 text-sm font-medium text-white">
            <i data-lucide="plus" class="h-4 w-4"></i> Tambah Siswa
        </a>
    </div>
</div>

<div class="rounded-3xl bg-white p-6">
    <form method="GET" action="{{ route('siswa.index') }}" class="mb-5 flex flex-wrap gap-3">
        @if ($kelasId)
            <input type="hidden" name="kelas" value="{{ $kelasId }}">
        @endif
        @if ($rayonId)
            <input type="hidden" name="rayon" value="{{ $rayonId }}">
        @endif
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari NIS, nama siswa, atau kelas..." class="w-full max-w-xs rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2 text-sm outline-none focus:border-brand">
        <select name="sort" class="rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2 text-sm outline-none">
            <option value="nama_siswa" @selected($sort === 'nama_siswa')>Urut Nama</option>
            <option value="nis" @selected($sort === 'nis')>Urut NIS</option>
            <option value="tanggal_lahir" @selected($sort === 'tanggal_lahir')>Urut Tanggal Lahir</option>
        </select>
        <select name="direction" class="rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2 text-sm outline-none">
            <option value="asc" @selected($direction === 'asc')>Naik (A-Z)</option>
            <option value="desc" @selected($direction === 'desc')>Turun (Z-A)</option>
        </select>
        <button type="submit" class="rounded-full bg-brand-mint px-5 py-2 text-sm font-medium text-brand">Terapkan</button>
    </form>

    <div class="overflow-x-auto">
        <table class="datatable w-full text-left text-sm">
            <thead>
                <tr class="border-b border-brand/10 text-xs uppercase text-brand">
                    <th class="py-3 px-3">No</th>
                    <th class="py-3 px-3">NIS</th>
                    <th class="py-3 px-3">Nama Siswa</th>
                    <th class="py-3 px-3">L/P</th>
                    <th class="py-3 px-3">Tanggal Lahir</th>
                    <th class="py-3 px-3">Kelas</th>
                    <th class="py-3 px-3">Rayon</th>
                    <th class="py-3 px-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($siswas as $index => $siswa)
                    <tr class="border-b border-brand/5">
                        <td class="py-3 px-3">{{ $index + 1 }}</td>
                        <td class="py-3 px-3">{{ $siswa->nis }}</td>
                        <td class="py-3 px-3 font-medium text-brand">{{ $siswa->nama_siswa }}</td>
                        <td class="py-3 px-3">{{ $siswa->jenis_kelamin }}</td>
                        <td class="py-3 px-3">{{ $siswa->tanggal_lahir }}</td>
                        <td class="py-3 px-3">{{ $siswa->kelas->nama_kelas ?? '-' }}</td>
                        <td class="py-3 px-3">{{ $siswa->rayon->nama_rayon ?? '-' }}</td>
                        <td class="py-3 px-3 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('siswa.edit', $siswa->id_siswa) }}" class="rounded-full bg-brand-mint px-3.5 py-1.5 text-xs font-medium text-brand">Edit</a>
                                <form action="{{ route('siswa.destroy', $siswa->id_siswa) }}" method="POST" onsubmit="return confirm('Hapus data siswa ini?')">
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

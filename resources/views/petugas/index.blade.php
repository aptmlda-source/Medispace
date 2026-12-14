@extends('layouts.dashboard')
@section('title', 'Data Petugas')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-brand">Data Petugas</h1>
        <p class="text-sm">Kelola akun admin dan petugas UKS (tersinkronisasi dengan login).</p>
    </div>
    <a href="{{ route('petugas.create') }}" class="inline-flex items-center gap-2 rounded-full bg-brand px-5 py-2.5 text-sm font-medium text-white">
        <i data-lucide="plus" class="h-4 w-4"></i> Tambah Petugas
    </a>
</div>

<div class="rounded-3xl bg-white p-6">
    <form method="GET" action="{{ route('petugas.index') }}" class="mb-5 flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, username, atau email..." class="w-full max-w-xs rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2 text-sm outline-none focus:border-brand">
        <select name="direction" class="rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2 text-sm outline-none">
            <option value="asc" @selected($direction === 'asc')>Urut A - Z</option>
            <option value="desc" @selected($direction === 'desc')>Urut Z - A</option>
        </select>
        <button type="submit" class="rounded-full bg-brand-mint px-5 py-2 text-sm font-medium text-brand">Cari</button>
    </form>

    <div class="overflow-x-auto">
        <table class="datatable w-full text-left text-sm">
            <thead>
                <tr class="border-b border-brand/10 text-xs uppercase text-brand">
                    <th class="py-3 px-3">No</th>
                    <th class="py-3 px-3">Nama Petugas</th>
                    <th class="py-3 px-3">Username</th>
                    <th class="py-3 px-3">Email</th>
                    <th class="py-3 px-3">Peran</th>
                    <th class="py-3 px-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($petugas as $index => $item)
                    <tr class="border-b border-brand/5">
                        <td class="py-3 px-3">{{ $index + 1 }}</td>
                        <td class="py-3 px-3 font-medium text-brand">{{ $item->nama_petugas }}</td>
                        <td class="py-3 px-3">{{ $item->user?->username ?? '-' }}</td>
                        <td class="py-3 px-3">{{ $item->user?->email ?? '-' }}</td>
                        <td class="py-3 px-3">
                            <span class="rounded-full bg-brand-mint px-3 py-1 text-xs font-medium uppercase text-brand">{{ $item->user?->role ?? '-' }}</span>
                        </td>
                        <td class="py-3 px-3 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('petugas.edit', $item->id_petugas) }}" class="rounded-full bg-brand-mint px-3.5 py-1.5 text-xs font-medium text-brand">Edit</a>
                                <form action="{{ route('petugas.destroy', $item->id_petugas) }}" method="POST" onsubmit="return confirm('Hapus petugas ini beserta akun loginnya?')">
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

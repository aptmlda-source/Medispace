@extends('layouts.dashboard')
@section('title', 'Edit Kunjungan')

@section('content')
<div class="mb-6">
    <a href="{{ route('kunjungan.index') }}" class="text-xs font-medium text-brand">&larr; Kembali ke Data Kunjungan</a>
    <h1 class="mt-2 text-2xl font-bold text-brand">Edit Kunjungan UKS</h1>
</div>

<div class="max-w-xl rounded-3xl bg-white p-6">
    <form action="{{ route('kunjungan.update', $kunjungan->id_kunjungan) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')
        <div>
            <label for="id_siswa" class="block text-xs font-medium text-brand">Siswa</label>
            <select id="id_siswa" name="id_siswa" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
                @foreach ($siswa as $item)
                    <option value="{{ $item->id_siswa }}" @selected(old('id_siswa', $kunjungan->id_siswa) == $item->id_siswa)>
                        {{ $item->nis }} - {{ $item->nama_siswa }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="id_petugas" class="block text-xs font-medium text-brand">Petugas UKS</label>
            <select id="id_petugas" name="id_petugas" class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
                <option value="">-- Belum ditangani / Pilih Petugas --</option>
                @foreach ($petugas as $item)
                    <option value="{{ $item->id_petugas }}" @selected(old('id_petugas', $kunjungan->id_petugas) == $item->id_petugas)>{{ $item->nama_petugas }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="tanggal_kunjungan" class="block text-xs font-medium text-brand">Tanggal Kunjungan</label>
                <input type="date" id="tanggal_kunjungan" name="tanggal_kunjungan" value="{{ old('tanggal_kunjungan', $kunjungan->tanggal_kunjungan) }}" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
            </div>
            <div>
                <label for="waktu_kunjungan" class="block text-xs font-medium text-brand">Waktu Kunjungan</label>
                <input type="time" id="waktu_kunjungan" name="waktu_kunjungan" value="{{ old('waktu_kunjungan', \Illuminate\Support\Str::substr($kunjungan->waktu_kunjungan, 0, 5)) }}" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
            </div>
        </div>

        <div>
            <label for="keluhan" class="block text-xs font-medium text-brand">Keluhan</label>
            <textarea id="keluhan" name="keluhan" rows="3" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">{{ old('keluhan', $kunjungan->keluhan) }}</textarea>
        </div>

        <button type="submit" class="rounded-full bg-brand px-6 py-3 text-sm font-medium text-white">Perbarui Kunjungan</button>
    </form>
</div>
@endsection

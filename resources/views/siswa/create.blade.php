@extends('layouts.dashboard')
@section('title', 'Tambah Siswa')

@section('content')
<div class="mb-6">
    <a href="{{ route('siswa.index') }}" class="text-xs font-medium text-brand">&larr; Kembali ke Data Siswa</a>
    <h1 class="mt-2 text-2xl font-bold text-brand">Tambah Siswa</h1>
</div>

<div class="max-w-xl rounded-3xl bg-white p-6">
    <form action="{{ route('siswa.store') }}" method="POST" class="space-y-5">
        @csrf
        <div>
            <label for="nis" class="block text-xs font-medium text-brand">NIS</label>
            <input type="text" id="nis" name="nis" value="{{ old('nis') }}" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
        </div>
        <div>
            <label for="nama_siswa" class="block text-xs font-medium text-brand">Nama Siswa</label>
            <input type="text" id="nama_siswa" name="nama_siswa" value="{{ old('nama_siswa') }}" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="jenis_kelamin" class="block text-xs font-medium text-brand">Jenis Kelamin</label>
                <select id="jenis_kelamin" name="jenis_kelamin" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
                    <option value="L" @selected(old('jenis_kelamin') === 'L')>Laki-laki (L)</option>
                    <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan (P)</option>
                </select>
            </div>
            <div>
                <label for="tanggal_lahir" class="block text-xs font-medium text-brand">Tanggal Lahir</label>
                <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
            </div>
        </div>
        <div>
            <label for="id_kelas" class="block text-xs font-medium text-brand">Kelas</label>
            <select id="id_kelas" name="id_kelas" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
                <option value="">Pilih Kelas</option>
                @foreach ($kelas as $item)
                    <option value="{{ $item->id_kelas }}" @selected(old('id_kelas') == $item->id_kelas)>
                        {{ $item->nama_kelas }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="id_rayon" class="block text-xs font-medium text-brand">Rayon</label>
            <select id="id_rayon" name="id_rayon" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
                <option value="">Pilih Rayon</option>
                @foreach ($rayons as $rayon)
                    <option value="{{ $rayon->id_rayon }}" @selected(old('id_rayon') == $rayon->id_rayon)>{{ $rayon->nama_rayon }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="rounded-full bg-brand px-6 py-3 text-sm font-medium text-white">Simpan Siswa</button>
    </form>
</div>
@endsection

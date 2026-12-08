@extends('layouts.dashboard')
@section('title', 'Edit Kelas')

@section('content')
<div class="mb-6">
    <a href="{{ route('kelas.index') }}" class="text-xs font-medium text-brand">&larr; Kembali ke Data Kelas</a>
    <h1 class="mt-2 text-2xl font-bold text-brand">Edit Kelas</h1>
</div>

<div class="max-w-xl rounded-3xl bg-white p-6">
    <form action="{{ route('kelas.update', $kelas->id_kelas) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')
        <div>
            <label for="nama_kelas" class="block text-xs font-medium text-brand">Nama Kelas</label>
            <input type="text" id="nama_kelas" name="nama_kelas" value="{{ old('nama_kelas', $kelas->nama_kelas) }}" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
        </div>
        <button type="submit" class="rounded-full bg-brand px-6 py-3 text-sm font-medium text-white">Perbarui Kelas</button>
    </form>
</div>
@endsection

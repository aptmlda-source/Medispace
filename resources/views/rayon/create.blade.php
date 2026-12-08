@extends('layouts.dashboard')
@section('title', 'Tambah Rayon')

@section('content')
<div class="mb-6">
    <a href="{{ route('rayon.index') }}" class="text-xs font-medium text-brand">&larr; Kembali ke Data Rayon</a>
    <h1 class="mt-2 text-2xl font-bold text-brand">Tambah Rayon</h1>
</div>

<div class="max-w-xl rounded-3xl bg-white p-6">
    <form action="{{ route('rayon.store') }}" method="POST" class="space-y-5">
        @csrf
        <div>
            <label for="nama_rayon" class="block text-xs font-medium text-brand">Nama Rayon</label>
            <input type="text" id="nama_rayon" name="nama_rayon" value="{{ old('nama_rayon') }}" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
        </div>
        <button type="submit" class="rounded-full bg-brand px-6 py-3 text-sm font-medium text-white">Simpan Rayon</button>
    </form>
</div>
@endsection

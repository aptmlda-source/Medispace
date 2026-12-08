@extends('layouts.dashboard')
@section('title', 'Dashboard')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-3xl font-bold text-brand">Dashboard MEDISPACE</h1>
        <p class="mt-1 text-sm">Selamat datang kembali, <span class="font-medium text-brand">{{ $user->name }}</span>.</p>
    </div>

    @if (in_array($user->role, ['admin', 'petugas'], true))
        <a href="{{ route('kunjungan.create') }}" class="inline-flex items-center gap-2 rounded-full bg-brand px-5 py-2.5 text-sm font-medium text-white">
            <i data-lucide="plus" class="h-4 w-4"></i> Catat Kunjungan
        </a>
    @endif
</div>

@if ($user->role === 'siswa')
    <div class="rounded-3xl bg-white p-8">
        <span class="inline-block rounded-full bg-brand-mint px-4 py-1 text-xs font-bold uppercase text-brand">Akun Siswa</span>
        <h2 class="mt-4 text-2xl font-bold text-brand">Halo, {{ $user->name }}!</h2>
        <p class="mt-2 max-w-2xl text-sm">Akun Anda terdaftar sebagai siswa di MEDISPACE. Jika Anda mengalami keluhan kesehatan di sekolah, silakan kunjungi ruang UKS agar petugas dapat mencatat kunjungan, melakukan pemeriksaan, dan memberikan penanganan yang tepat.</p>
        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('home') }}" class="rounded-full bg-brand-mint px-5 py-2.5 text-sm font-medium text-brand">Kembali ke Beranda</a>
        </div>
    </div>
@else
    {{-- KARTU STATISTIK --}}
    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-3xl bg-white p-6">
            <p class="text-xs font-bold uppercase text-brand-muted">Total Siswa</p>
            <p class="mt-3 text-4xl font-bold text-brand">{{ $totalSiswa }}</p>
            <a href="{{ route('siswa.index') }}" class="mt-4 inline-flex items-center gap-1 text-xs font-medium text-brand">Kelola siswa <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i></a>
        </div>
        <div class="rounded-3xl bg-white p-6">
            <p class="text-xs font-bold uppercase text-brand-muted">Jenis Obat</p>
            <p class="mt-3 text-4xl font-bold text-brand">{{ $totalObat }}</p>
            <a href="{{ route('obat.index') }}" class="mt-4 inline-flex items-center gap-1 text-xs font-medium text-brand">Kelola obat <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i></a>
        </div>
        <div class="rounded-3xl bg-white p-6">
            <p class="text-xs font-bold uppercase text-brand-muted">Kunjungan Hari Ini</p>
            <p class="mt-3 text-4xl font-bold text-brand">{{ $kunjunganHariIni }}</p>
            <a href="{{ route('kunjungan.index') }}" class="mt-4 inline-flex items-center gap-1 text-xs font-medium text-brand">Lihat kunjungan <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i></a>
        </div>
        <div class="rounded-3xl bg-white p-6">
            <p class="text-xs font-bold uppercase text-brand-muted">Petugas UKS</p>
            <p class="mt-3 text-4xl font-bold text-brand">{{ $totalPetugas }}</p>
            <span class="mt-4 inline-block text-xs">Aktif melayani UKS</span>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        {{-- PERINGATAN STOK OBAT MENIPIS --}}
        <div class="rounded-3xl bg-white p-6">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-brand">Stok Obat Menipis</h2>
                <a href="{{ route('obat_masuk.create') }}" class="text-xs font-medium text-brand underline">+ Tambah Obat Masuk</a>
            </div>
            <div class="mt-4 space-y-3">
                @forelse ($obatMenipis as $item)
                    <div class="flex items-center justify-between rounded-2xl bg-amber-50 px-4 py-3 text-sm">
                        <div>
                            <p class="font-medium text-brand">{{ $item->nama_obat }}</p>
                            <p class="text-xs">Minimum: {{ $item->stok_minimum }} {{ $item->satuan }}</p>
                        </div>
                        <span class="rounded-full bg-amber-200 px-3 py-1 text-xs font-bold text-amber-900">
                            Sisa {{ $item->stok_obat }} {{ $item->satuan }}
                        </span>
                    </div>
                @empty
                    <p class="rounded-2xl bg-brand-bg px-4 py-4 text-sm">Semua persediaan obat dalam batas aman.</p>
                @endforelse
            </div>
        </div>

        {{-- KUNJUNGAN TERBARU --}}
        <div class="rounded-3xl bg-white p-6">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-brand">Kunjungan Terbaru</h2>
                <a href="{{ route('kunjungan.index') }}" class="text-xs font-medium text-brand underline">Lihat semua</a>
            </div>
            <div class="mt-4 space-y-3">
                @forelse ($kunjunganTerbaru as $item)
                    <a href="{{ route('kunjungan.show', $item->id_kunjungan) }}" class="flex items-center justify-between rounded-2xl bg-brand-bg px-4 py-3 text-sm hover:bg-brand-mint/50">
                        <div>
                            <p class="font-medium text-brand">{{ $item->siswa->nama_siswa ?? '-' }} ({{ $item->siswa->kelas->nama_kelas ?? '-' }})</p>
                            <p class="text-xs">{{ $item->tanggal_kunjungan }} · {{ \Illuminate\Support\Str::limit($item->keluhan, 45) }}</p>
                        </div>
                    </a>
                @empty
                    <p class="rounded-2xl bg-brand-bg px-4 py-4 text-sm">Belum ada data kunjungan.</p>
                @endforelse
            </div>
        </div>
    </div>
@endif
@endsection

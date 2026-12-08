@extends('layouts.dashboard')
@section('title', 'Detail Pemeriksaan')

@section('content')
@php
    $kunjungan = $pemeriksaan->kunjungan;
    $siswa = $kunjungan?->siswa;
@endphp

<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <a href="{{ route('detail_pemeriksaan.index') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-brand hover:underline">
            <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i> Kembali ke Daftar Pemeriksaan
        </a>
        <h1 class="mt-2 text-2xl font-bold text-brand sm:text-3xl">Detail Pemeriksaan {{ $pemeriksaan->id_detail }}</h1>
        <p class="mt-1 text-sm text-brand-muted">Informasi lengkap hasil pemeriksaan medis siswa di UKS.</p>
    </div>

    <div class="flex flex-wrap items-center gap-2">
        @if ($kunjungan)
            <a href="{{ route('kunjungan.show', $kunjungan->id_kunjungan) }}" class="inline-flex items-center gap-1.5 rounded-full border border-brand/15 bg-white px-4 py-2 text-xs font-medium text-brand transition hover:bg-brand-bg">
                <i data-lucide="heart" class="h-3.5 w-3.5"></i> Lihat Kunjungan
            </a>
        @endif
        <a href="{{ route('detail_pemeriksaan.edit', $pemeriksaan->id_detail) }}" class="inline-flex items-center gap-1.5 rounded-full bg-brand px-4 py-2 text-xs font-medium text-white transition hover:bg-emerald-800">
            <i data-lucide="pencil" class="h-3.5 w-3.5"></i> Edit Pemeriksaan
        </a>
    </div>
</div>

{{-- INFORMASI SISWA & KUNJUNGAN --}}
<section class="mb-6 rounded-3xl border border-brand/10 bg-white p-6">
    <h2 class="text-lg font-bold text-brand">Informasi Siswa &amp; Kunjungan</h2>

    <div class="mt-4 grid gap-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl bg-brand-bg p-4">
            <p class="text-xs text-brand-muted">Nama Siswa</p>
            <p class="mt-1 font-semibold text-brand">{{ $siswa->nama_siswa ?? '-' }}</p>
            <p class="mt-0.5 text-xs text-brand-muted">NIS: {{ $siswa->nis ?? '-' }}</p>
        </div>

        <div class="rounded-2xl bg-brand-bg p-4">
            <p class="text-xs text-brand-muted">Kelas / Rayon</p>
            <p class="mt-1 font-semibold text-brand">{{ $siswa->kelas->nama_kelas ?? '-' }}</p>
            <p class="mt-0.5 text-xs text-brand-muted">{{ $siswa->rayon->nama_rayon ?? '-' }}</p>
        </div>

        <div class="rounded-2xl bg-brand-bg p-4">
            <p class="text-xs text-brand-muted">Tanggal &amp; Waktu</p>
            <p class="mt-1 font-semibold text-brand">
                {{ $kunjungan?->tanggal_kunjungan ? \Illuminate\Support\Carbon::parse($kunjungan->tanggal_kunjungan)->locale('id')->translatedFormat('d F Y') : '-' }}
            </p>
            <p class="mt-0.5 text-xs text-brand-muted">{{ $kunjungan?->waktu_kunjungan ? substr((string) $kunjungan->waktu_kunjungan, 0, 5).' WIB' : '-' }}</p>
        </div>

        <div class="rounded-2xl bg-brand-bg p-4">
            <p class="text-xs text-brand-muted">Petugas UKS</p>
            <p class="mt-1 font-semibold text-brand">{{ $kunjungan?->petugas->nama_petugas ?? '-' }}</p>
            <p class="mt-0.5 text-xs text-brand-muted">Kunjungan {{ $kunjungan?->id_kunjungan ?? '-' }}</p>
        </div>
    </div>

    @if ($kunjungan?->keluhan)
        <div class="mt-4 rounded-2xl bg-brand-mint/50 p-4 text-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-brand">Keluhan Awal</p>
            <p class="mt-1 leading-relaxed text-brand">{{ $kunjungan->keluhan }}</p>
        </div>
    @endif
</section>

<div class="grid gap-6 lg:grid-cols-2">
    {{-- HASIL PEMERIKSAAN --}}
    <section class="rounded-3xl border border-brand/10 bg-white p-6">
        <h2 class="text-lg font-bold text-brand">Hasil Pemeriksaan Medis</h2>

        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl bg-brand-bg p-4">
                <div class="flex items-center gap-2 text-xs text-brand-muted">
                    <i data-lucide="thermometer" class="h-4 w-4 text-brand"></i> Suhu Tubuh
                </div>
                <p class="mt-2 text-2xl font-bold text-brand">{{ $pemeriksaan->suhu_tubuh }} °C</p>
            </div>

            <div class="rounded-2xl bg-brand-bg p-4">
                <div class="flex items-center gap-2 text-xs text-brand-muted">
                    <i data-lucide="activity" class="h-4 w-4 text-brand"></i> Tekanan Darah
                </div>
                <p class="mt-2 text-2xl font-bold text-brand">{{ $pemeriksaan->tekanan_darah }}</p>
            </div>
        </div>

        <div class="mt-4 space-y-4 text-sm">
            <div class="rounded-2xl bg-brand-bg p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-brand">Kondisi Siswa</p>
                <p class="mt-1.5 leading-relaxed text-brand-muted">{{ $pemeriksaan->kondisi_siswa }}</p>
            </div>

            <div class="rounded-2xl bg-brand-bg p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-brand">Tindakan Medis</p>
                <p class="mt-1.5 leading-relaxed text-brand-muted">{{ $pemeriksaan->tindakan }}</p>
            </div>

            <div class="rounded-2xl bg-brand-bg p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-brand">Catatan Tambahan</p>
                <p class="mt-1.5 leading-relaxed text-brand-muted">{{ $pemeriksaan->catatan ?: 'Tidak ada catatan tambahan.' }}</p>
            </div>
        </div>
    </section>

    {{-- OBAT YANG DIBERIKAN --}}
    <section class="rounded-3xl border border-brand/10 bg-white p-6">
        <div class="flex items-center justify-between gap-2">
            <h2 class="text-lg font-bold text-brand">Obat yang Diberikan</h2>
            @if ($kunjungan)
                <a href="{{ route('kunjungan.show', $kunjungan->id_kunjungan) }}" class="text-xs font-medium text-brand hover:underline">
                    Kelola di Kunjungan &rarr;
                </a>
            @endif
        </div>

        <div class="mt-4 space-y-3">
            @forelse ($kunjungan?->daftarObat ?? [] as $obat)
                <div class="flex items-center justify-between gap-3 rounded-2xl bg-brand-bg px-4 py-3.5 text-sm">
                    <div>
                        <p class="font-semibold text-brand">{{ $obat->nama_obat }}</p>
                        @if ($obat->pivot->aturan_pemberian)
                            <p class="mt-0.5 text-xs text-brand-muted">{{ $obat->pivot->aturan_pemberian }}</p>
                        @endif
                    </div>
                    <span class="shrink-0 rounded-full bg-brand-mint px-3 py-1 text-xs font-medium text-brand">
                        {{ $obat->pivot->jumlah }} {{ $obat->satuan }}
                    </span>
                </div>
            @empty
                <div class="rounded-2xl bg-brand-bg px-4 py-8 text-center">
                    <i data-lucide="pill" class="mx-auto h-7 w-7 text-brand/40"></i>
                    <p class="mt-2 text-sm font-medium text-brand">Belum ada obat diberikan</p>
                    <p class="mt-1 text-xs text-brand-muted">Tidak ada catatan pemberian obat pada kunjungan ini.</p>
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection

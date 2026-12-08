@extends('layouts.dashboard')
@section('title', 'Dashboard Admin')

@section('content')
<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
    <div>
        <h1 class="text-4xl font-medium tracking-tight text-brand">Dashboard</h1>
        <p class="mt-1 text-sm">Ringkasan layanan kesehatan sekolah dalam satu pandangan.</p>
    </div>
    <a href="{{ route('kunjungan.create') }}" class="inline-flex items-center gap-2 rounded-full bg-brand px-5 py-2.5 text-sm font-medium text-white">
        + Catat kunjungan
    </a>
</div>

{{-- GREETING BANNER --}}
<section class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-3xl bg-brand-mint px-8 py-7">
    <div>
        <h2 class="text-3xl font-medium tracking-tight text-brand">{{ $salam }}, {{ $firstName }}.</h2>
        <p class="mt-2 text-sm text-brand">
            Ringkasan kunjungan dan layanan UKS hari ini.
        </p>
    </div>
    <div class="text-right text-xs text-brand">
        <p class="font-medium">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</p>
        <p class="mt-1 text-brand-muted">Tahun ajaran 2026/2027</p>
    </div>
</section>

{{-- 4 STAT CARDS --}}
<section class="mb-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
    <div class="rounded-3xl bg-white p-6">
        <div class="flex items-center gap-2 text-xs text-brand-muted">
            <i data-lucide="users" class="h-4 w-4 text-brand"></i> Total siswa
        </div>
        <p class="mt-4 text-4xl font-medium text-brand">{{ number_format($totalSiswa, 0, ',', '.') }}</p>
        <p class="mt-3 text-xs">{{ $totalKelas }} kelas · {{ $totalRayon }} rayon</p>
    </div>

    <div class="rounded-3xl bg-white p-6">
        <div class="flex items-center gap-2 text-xs text-brand-muted">
            <i data-lucide="heart" class="h-4 w-4 text-brand"></i> Kunjungan hari ini</div>
        <p class="mt-4 text-4xl font-medium text-brand">{{ $kunjunganHariIni }}</p>
        <p class="mt-3 text-xs">Total kunjungan tercatat hari ini</p>
    </div>

    <div class="rounded-3xl bg-white p-6">
        <div class="flex items-center gap-2 text-xs text-brand-muted">
            <i data-lucide="activity" class="h-4 w-4 text-brand"></i> Kunjungan bulan ini
        </div>
        <p class="mt-4 text-4xl font-medium text-brand">{{ $kunjunganBulanIni }}</p>
        <p class="mt-3 text-xs">Total tercatat bulan ini</p>
    </div>

    <div class="rounded-3xl bg-white p-6">
        <div class="flex items-center gap-2 text-xs text-brand-muted">
            <i data-lucide="pill" class="h-4 w-4 text-brand"></i> Obat stok rendah</div>
        <p class="mt-4 text-4xl font-medium text-brand">{{ $obatMenipis->count() }}</p>
        <p class="mt-3 text-xs">Perlu pengadaan ulang</p>
    </div>
</section>

{{-- KUNJUNGAN TERBARU --}}
<section class="mb-6 rounded-3xl bg-white p-6">
    <div class="mb-4 flex items-center justify-between">
        <h2 class="text-xl font-medium text-brand">Kunjungan terbaru</h2>
        <a href="{{ route('kunjungan.index') }}" class="inline-flex items-center gap-1 text-xs font-medium text-brand">Lihat semua <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="rounded-xl bg-brand-bg text-xs text-brand-muted">
                    <th class="py-3 px-4 font-medium">ID kunjungan</th>
                    <th class="py-3 px-4 font-medium">Nama siswa</th>
                    <th class="py-3 px-4 font-medium">Kelas</th>
                    <th class="py-3 px-4 font-medium">Keluhan</th>
                    <th class="py-3 px-4 font-medium">Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kunjunganTerbaru as $item)
                    <tr class="border-b border-brand/5 last:border-b-0">
                        <td class="py-3.5 px-4 text-xs">KJ-{{ sprintf('%04d', $item->id_kunjungan) }}</td>
                        <td class="py-3.5 px-4 font-medium text-brand">
                            <a href="{{ route('kunjungan.show', $item->id_kunjungan) }}" class="hover:underline">
                                {{ $item->siswa->nama_siswa ?? '-' }}
                            </a>
                        </td>
                        <td class="py-3.5 px-4">{{ $item->siswa->kelas->nama_kelas ?? '-' }}</td>
                        <td class="py-3.5 px-4">{{ \Illuminate\Support\Str::limit($item->keluhan, 40) }}</td>
                        <td class="py-3.5 px-4">{{ \Illuminate\Support\Str::substr($item->waktu_kunjungan, 0, 5) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-6 text-center text-sm text-brand-muted">Belum ada data kunjungan tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection

@extends('layouts.dashboard')
@section('title', 'Ruang Siswa')

@section('content')
<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="text-xs text-brand-muted">Dashboard</p>
        <h1 class="mt-1 text-4xl font-medium tracking-tight text-brand">Ruang sehatmu</h1>
        <p class="mt-1 text-sm">Satu ruang untuk kesehatan dan kebiasaan baikmu.</p>
    </div>
    <a href="{{ route('ruang_siswa.riwayat') }}#form-kunjungan" class="inline-flex items-center gap-2 rounded-full bg-brand px-5 py-2.5 text-sm font-medium text-white transition hover:bg-emerald-800">
        <i data-lucide="plus" class="h-4 w-4"></i> Daftar Kunjungan
    </a>
</div>

{{-- GREETING BANNER SISWA --}}
<section class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-3xl bg-brand-mint px-8 py-7">
    <div>
        <h2 class="text-3xl font-medium tracking-tight text-brand">Halo, {{ $firstName }}! Tetap jaga sehatmu.</h2>
        <p class="mt-2 text-xs font-bold text-brand">
            @if ($siswa)
                {{ $siswa->kelas->nama_kelas ?? '-' }} · {{ $siswa->rayon->nama_rayon ?? '-' }} · NIS {{ $siswa->nis }}
            @else
                Username: {{ $user->username }} · Akun Siswa MEDISPACE
            @endif
        </p>
        <p class="mt-2 text-sm text-brand-muted">Langkah kecil hari ini, kebiasaan sehat untuk masa depan.</p>
    </div>
    <div class="text-right text-xs text-brand">
        <p class="font-medium">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</p>
        <p class="mt-1 text-brand-muted">Tahun ajaran 2026/2027</p>
    </div>
</section>

{{-- 3 STAT CARDS --}}
<section class="mb-6 grid gap-5 sm:grid-cols-2">
    <div class="rounded-3xl bg-white p-6">
        <div class="flex items-center gap-2 text-xs text-brand-muted">
            <i data-lucide="heart" class="h-4 w-4 text-brand"></i> Kunjungan semester ini
        </div>
        <p class="mt-4 text-4xl font-medium text-brand">{{ $riwayatKunjungan->count() }}</p>
        <p class="mt-3 text-xs">Riwayat tercatat di UKS</p>
    </div>

    <div class="rounded-3xl bg-white p-6">
        <div class="flex items-center gap-2 text-xs text-brand-muted">
            <i data-lucide="calendar" class="h-4 w-4 text-brand"></i> Kunjungan terakhir
        </div>
        <p class="mt-4 text-4xl font-medium text-brand">
            {{ $kunjunganTerakhir ? \Carbon\Carbon::parse($kunjunganTerakhir->tanggal_kunjungan)->locale('id')->translatedFormat('d M') : '-' }}
        </p>
        <p class="mt-3 text-xs">
            {{ $kunjunganTerakhir ? \Illuminate\Support\Str::substr($kunjunganTerakhir->waktu_kunjungan, 0, 5).' WIB · '.\Illuminate\Support\Str::limit($kunjunganTerakhir->keluhan, 25) : 'Belum ada kunjungan' }}
        </p>
    </div>

</section>

{{-- KUNJUNGAN TERAKHIRMU + KEBIASAAN BAIK --}}
<section class="mb-8 grid gap-6 lg:grid-cols-[1.8fr_1fr]">
    <div class="rounded-3xl bg-white p-6">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-medium text-brand">Kunjungan terakhirmu</h3>
        </div>

        @if ($kunjunganTerakhir)
            <p class="mt-2 text-xs">
                {{ \Carbon\Carbon::parse($kunjunganTerakhir->tanggal_kunjungan)->locale('id')->translatedFormat('d F Y') }} ·
                {{ \Illuminate\Support\Str::substr($kunjunganTerakhir->waktu_kunjungan, 0, 5) }} WIB
            </p>
            <h4 class="mt-3 text-2xl font-medium text-brand">{{ $kunjunganTerakhir->keluhan }}</h4>

            <div class="mt-4 grid gap-4 rounded-2xl bg-brand-bg p-4 sm:grid-cols-3">
                <div>
                    <p class="text-xs">Suhu tubuh</p>
                    <p class="mt-1 text-base font-medium text-brand">
                        {{ $kunjunganTerakhir->detailPemeriksaan ? $kunjunganTerakhir->detailPemeriksaan->suhu_tubuh.' °C' : '-' }}
                    </p>
                </div>
                <div>
                    <p class="text-xs">Tekanan darah</p>
                    <p class="mt-1 text-base font-medium text-brand">
                        {{ $kunjunganTerakhir->detailPemeriksaan->tekanan_darah ?? '-' }}
                    </p>
                </div>
                <div>
                    <p class="text-xs">Petugas</p>
                    <p class="mt-1 text-base font-medium text-brand">
                        {{ $kunjunganTerakhir->petugas->nama_petugas ?? '-' }}
                    </p>
                </div>
            </div>

            <p class="mt-4 text-xs leading-relaxed">
                {{ $kunjunganTerakhir->detailPemeriksaan->tindakan ?? 'Belum ada catatan tindakan pemeriksaan.' }}
                @if ($kunjunganTerakhir->detailPemeriksaan?->catatan)
                    {{ $kunjunganTerakhir->detailPemeriksaan->catatan }}
                @endif
            </p>
        @else
            <p class="mt-4 rounded-2xl bg-brand-bg p-4 text-sm">
                Belum ada riwayat kunjungan UKS yang terhubung dengan akunmu. Jika merasa kurang sehat, silakan datang ke ruang UKS.
            </p>
        @endif

        <a href="{{ route('ruang_siswa.riwayat') }}" class="mt-5 inline-flex items-center gap-1.5 rounded-full border border-brand/15 px-5 py-2 text-xs font-medium text-brand">
            Lihat riwayat kunjungan <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
        </a>
    </div>

    <div class="flex flex-col justify-between rounded-3xl bg-brand p-7 text-white">
        <div>
            <h3 class="text-2xl font-medium">Kebiasaan baik</h3>
            <ul class="mt-5 space-y-3 text-sm text-white/90">
                <li class="flex items-center gap-2.5"><i data-lucide="check" class="h-4 w-4"></i> Minum air putih secara teratur</li>
                <li class="flex items-center gap-2.5"><i data-lucide="check" class="h-4 w-4"></i> Jangan lewatkan sarapan</li>
                <li class="flex items-center gap-2.5"><i data-lucide="check" class="h-4 w-4"></i> Bergerak aktif, mulai perlahan</li>
                <li class="flex items-center gap-2.5"><i data-lucide="check" class="h-4 w-4"></i> Tidur cukup 8–10 jam</li>
            </ul>
        </div>
        <p class="mt-6 text-xs text-white/75">Merasa kurang sehat? Minta izin guru untuk datang ke UKS.</p>
    </div>
</section>

{{-- JELAJAHI RUANG SEHATMU --}}
<section>
    <h2 class="mb-4 text-xl font-medium text-brand">Jelajahi ruang sehatmu</h2>
    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-2">
        <div class="rounded-3xl bg-white p-6">
            <i data-lucide="activity" class="h-5 w-5 text-brand"></i>
            <h3 class="mt-4 text-base font-medium text-brand">Kalkulator BMI</h3>
            <p class="mt-1.5 text-xs">Kenali BMI sesuai usiamu.</p>
            <a href="{{ route('ruang_siswa.bmi') }}" class="mt-4 inline-flex items-center gap-1 text-xs font-medium text-brand">Buka fitur <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i></a>
        </div>


        <div class="rounded-3xl bg-white p-6">
            <i data-lucide="utensils" class="h-5 w-5 text-brand"></i>
            <h3 class="mt-4 text-base font-medium text-brand">Pola Makan Sehat</h3>
            <p class="mt-1.5 text-xs">Gizi seimbang setiap hari.</p>
            <a href="{{ route('ruang_siswa.makan') }}" class="mt-4 inline-flex items-center gap-1 text-xs font-medium text-brand">Buka fitur <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i></a>
        </div>
    </div>

    <p class="mt-6 flex items-center gap-2 text-xs text-brand-muted">
        <i data-lucide="shield-check" class="h-4 w-4 text-brand"></i>
        Privat untuk {{ $firstName }} {{ $siswa ? '· NIS '.$siswa->nis : '' }} / Informasi kesehatan bukan pengganti konsultasi petugas UKS.
    </p>
</section>
@endsection

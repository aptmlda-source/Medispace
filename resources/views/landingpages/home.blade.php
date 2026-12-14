@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
@php
    $cara = [
        ['Hubungkan data sekolah', 'Kelola rayon, kelas, siswa, dan petugas dalam satu sumber data.'],
        ['Catat setiap layanan', 'Dokumentasikan kunjungan, hasil pemeriksaan, dan pemberian obat.'],
        ['Pantau evaluasi', 'Lihat tren kesehatan dan laporan persediaan untuk keputusan yang lebih baik.'],
    ];
    $faq = [
        ['Siapa yang dapat menggunakan MEDISPACE?', 'Petugas UKS dan admin mengelola layanan; siswa dapat melihat informasi kesehatannya sendiri.'],
        ['Apakah data kesehatan siswa aman?', 'Akses data dibatasi berdasarkan peran. Informasi kesehatan hanya ditampilkan kepada pihak yang berwenang.'],
        ['Bagaimana mulai menggunakan platform ini?', 'Daftarkan akun siswa untuk mengakses ruang siswa, atau masuk dengan akun yang dibuat oleh admin sekolah.'],
    ];
@endphp

{{-- HERO --}}
<section class="grid items-center gap-10 rounded-3xl bg-gradient-to-br from-[#E4EEE4] to-[#B7DDBB] p-8 sm:p-14 md:grid-cols-2">
    <div>
        <p class="text-xs font-bold uppercase text-brand">Sehat bersama. Tumbuh bersama.</p>
        <h1 class="mt-6 text-5xl font-medium leading-tight tracking-tight text-brand sm:text-7xl">Ruang sehat, masa depan lebih hebat.</h1>
        <p class="mt-6 max-w-md text-brand">Kelola layanan UKS dalam satu ruang yang terhubung. Dari kunjungan siswa hingga persediaan obat, lebih rapi, lebih mudah, lebih peduli.</p>
        <div class="mt-6 flex flex-wrap gap-3 text-sm">
            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-full bg-brand px-5 py-2.5 text-white">Mulai sekarang</a>
        </div>
        <p class="mt-6 text-xs text-brand">Untuk siswa, petugas UKS, dan sekolah yang lebih sehat.</p>
    </div>
    <div class="relative mx-auto h-[360px] w-full max-w-md">
        <div class="absolute left-0 top-0 w-60 rounded-3xl bg-white p-5">
            <p class="text-[10px] font-bold uppercase">UKS hari ini</p>
            <p class="mt-2 text-4xl text-brand">24 <span class="text-[10px] text-brand-muted">siswa terlayani</span></p>
            <div class="mt-4 flex h-14 items-end gap-2">
                @foreach ([30, 55, 45, 80, 65, 100, 60] as $h)
                    <span class="w-4 rounded-full {{ $h == 100 ? 'bg-brand' : 'bg-[#B7DDBB]' }}" style="height: {{ $h }}%"></span>
                @endforeach
            </div>
        </div>
        <div class="absolute left-4 top-48 flex items-center gap-2 rounded-full bg-white px-5 py-3 text-xs text-brand"><i data-lucide="check" class="h-3.5 w-3.5"></i> UKS siap melayani</div>
        <div class="absolute bottom-0 right-0 w-56 rounded-3xl bg-white p-5">
            <i data-lucide="shield-check" class="h-5 w-5 text-brand"></i>
            <p class="mt-3 font-medium text-brand">Setiap siswa, terjaga.</p>
            <p class="mt-2 text-[10px]">Riwayat kesehatan tersimpan aman dan terorganisir.</p>
        </div>
    </div>
</section>

{{-- CARA KERJA --}}
<section class="px-2 py-6 sm:px-6">
    <p class="text-xs font-bold uppercase text-brand">Cara kerja</p>
    <h2 class="mt-4 text-4xl font-medium tracking-tight text-brand">Tiga langkah, satu alur yang jelas.</h2>
    <div class="mt-8 grid gap-8 md:grid-cols-3">
        @foreach ($cara as $i => [$judul, $desc])
            <div><p class="text-4xl text-brand/60">{{ sprintf('%02d', $i + 1) }}</p><p class="mt-5 text-lg font-medium text-brand">{{ $judul }}</p><p class="mt-3 text-sm">{{ $desc }}</p></div>
        @endforeach
    </div>
</section>

{{-- RUANG BACA --}}
<section class="px-2 py-6 sm:px-6">
    <p class="text-xs font-bold uppercase text-brand">Ruang baca</p>
    <h2 class="mt-4 text-4xl font-medium tracking-tight text-brand">Kebiasaan kecil. Dampak besar.</h2>
    <div class="mt-8 grid gap-5 md:grid-cols-3">
        <article class="rounded-3xl bg-white p-4">
            <div class="flex h-24 items-center gap-3 rounded-2xl bg-brand-mint px-5 text-brand">
                <i data-lucide="heart" class="h-8 w-8"></i><span class="text-[10px] font-bold uppercase">Kesehatan siswa</span>
            </div>
            <h3 class="mt-5 px-2 text-xl font-medium text-brand">Ayo Bergerak, Sehat di Mulai dari Diri Sendiri</h3>
            <p class="mt-4 px-2 text-[10px]">5 menit baca &nbsp;•&nbsp; 4 Desember 2019</p>
            <a href="https://www.kemkes.go.id/id/%20ayo-bergerak-sehat-mulai-diri-sendiri" class="mt-3 inline-flex items-center gap-1.5 px-2 pb-2 text-xs font-medium text-brand">Baca artikel <i data-lucide="arrow-up-right" class="h-3 w-3"></i></a>
        </article>

        <article class="rounded-3xl bg-white p-4">
            <div class="flex h-24 items-center gap-3 rounded-2xl bg-brand-mint px-5 text-brand">
                <i data-lucide="book-open" class="h-8 w-8"></i><span class="text-[10px] font-bold uppercase">Gizi seimbang</span>
            </div>
            <h3 class="mt-5 px-2 text-xl font-medium text-brand">Sarapan Bergizi, Kunci Awal Hari yang Sehat dan Berenergi</h3>
            <p class="mt-4 px-2 text-[10px]">5 menit baca &nbsp;•&nbsp; 15 Januari 2026</p>
            <a href="https://www.alodokter.com/sarapan-bergizi-kunci-awal-hari-yang-sehat-dan-berenergi" class="mt-3 inline-flex items-center gap-1.5 px-2 pb-2 text-xs font-medium text-brand">Baca artikel <i data-lucide="arrow-up-right" class="h-3 w-3"></i></a>
        </article>

        <article class="rounded-3xl bg-white p-4">
            <div class="flex h-24 items-center gap-3 rounded-2xl bg-brand-mint px-5 text-brand">
                <i data-lucide="activity" class="h-8 w-8"></i><span class="text-[10px] font-bold uppercase">Pertolongan pertama</span>
            </div>
            <h3 class="mt-5 px-2 text-xl font-medium text-brand">4 Skill Pertolongan Pertama yang Wajib Kamu Kuasai</h3>
            <p class="mt-4 px-2 text-[10px]">5 menit baca &nbsp;•&nbsp; 6 Januari 2023</p>
            <a href="https://keslan.kemkes.go.id/view_artikel/2063/4-skill-pertolongan-pertama-yang-wajib-kamu-kuasai" class="mt-3 inline-flex items-center gap-1.5 px-2 pb-2 text-xs font-medium text-brand">Baca artikel <i data-lucide="arrow-up-right" class="h-3 w-3"></i></a>
        </article>
    </div>
</section>

{{-- FAQ --}}
<section class="grid gap-10 px-2 py-6 sm:px-6 md:grid-cols-[4fr_6fr]">
    <div>
        <p class="text-[10px] font-bold uppercase text-brand">Ada pertanyaan?</p>
        <h2 class="mt-4 text-4xl font-medium tracking-tight text-brand">Kami bantu menjawabnya.</h2>
    </div>
    <div class="space-y-5 rounded-3xl bg-white p-8">
        @foreach ($faq as [$tanya, $jawab])
            <div><p class="text-sm font-medium text-brand">{{ $tanya }}</p><p class="mt-3 text-xs">{{ $jawab }}</p></div>
        @endforeach
    </div>
</section>

{{-- CTA --}}
<section class="flex flex-wrap items-center justify-between gap-6 rounded-3xl bg-brand-mint p-8 sm:p-12">
    <h2 class="text-4xl font-medium leading-tight tracking-tight text-brand">Sekolah sehat dimulai<br>dari ruang yang terhubung.</h2>
    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-full bg-brand px-5 py-2.5 text-sm text-white">Mulai bersama MEDISPACE</a>
</section>
@endsection

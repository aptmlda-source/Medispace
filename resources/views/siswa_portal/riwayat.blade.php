@extends('layouts.dashboard')

@section('title', 'Riwayat Kunjungan UKS')

@section('content')
<div class="mb-6">
    <div>
        <h1 class="text-3xl font-medium tracking-tight text-brand sm:text-4xl">Riwayat Kunjungan UKS</h1>
        <p class="mt-1.5 text-sm text-brand-muted">Catatan kunjungan dan pemeriksaan yang terhubung dengan akunmu.</p>
    </div>
</div>

@if ($siswa)
    <section class="mb-6 rounded-3xl bg-brand-mint p-6 sm:p-7">
        <p class="text-xs font-medium text-brand-muted">Data siswa</p>
        <h2 class="mt-1 text-xl font-medium text-brand">{{ $siswa->nama_siswa }}</h2>
        <p class="mt-2 text-sm text-brand">
            NIS {{ $siswa->nis }}
            <span class="px-1.5">·</span>{{ $siswa->kelas->nama_kelas ?? 'Kelas belum terdata' }}
            <span class="px-1.5">·</span>{{ $siswa->rayon->nama_rayon ?? 'Rayon belum terdata' }}
        </p>
    </section>
@endif

<section class="space-y-4">
    @forelse ($riwayat as $kunjungan)
        <article class="rounded-3xl border border-brand/10 bg-white p-6 sm:p-7">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <p class="text-xs text-brand-muted">Kunjungan KJ-{{ sprintf('%04d', $kunjungan->id_kunjungan) }}</p>
                    <h2 class="mt-1 text-lg font-medium text-brand">
                        {{ \Illuminate\Support\Carbon::parse($kunjungan->tanggal_kunjungan)->locale('id')->translatedFormat('d F Y') }}
                    </h2>
                </div>
                <p class="rounded-full bg-brand-bg px-4 py-2 text-xs text-brand-muted">
                    {{ \Illuminate\Support\Str::substr($kunjungan->waktu_kunjungan, 0, 5) }} WIB
                </p>
            </div>

            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl bg-brand-bg p-4">
                    <p class="text-xs text-brand-muted">Keluhan</p>
                    <p class="mt-1 text-sm text-brand">{{ $kunjungan->keluhan }}</p>
                </div>
                <div class="rounded-2xl bg-brand-bg p-4">
                    <p class="text-xs text-brand-muted">Petugas</p>
                    <p class="mt-1 text-sm text-brand">{{ $kunjungan->petugas->nama_petugas ?? '—' }}</p>
                </div>
            </div>

            @if ($kunjungan->detailPemeriksaan)
                <div class="mt-5 border-t border-brand/10 pt-5">
                    <h3 class="text-sm font-medium text-brand">Hasil pemeriksaan</h3>
                    <div class="mt-3 grid gap-3 sm:grid-cols-3">
                        <div class="rounded-2xl bg-white p-4 ring-1 ring-brand/10">
                            <p class="text-xs text-brand-muted">Suhu tubuh</p>
                            <p class="mt-1 text-sm font-medium text-brand">{{ $kunjungan->detailPemeriksaan->suhu_tubuh ?? '—' }}{{ $kunjungan->detailPemeriksaan->suhu_tubuh ? ' °C' : '' }}</p>
                        </div>
                        <div class="rounded-2xl bg-white p-4 ring-1 ring-brand/10">
                            <p class="text-xs text-brand-muted">Tekanan darah</p>
                            <p class="mt-1 text-sm font-medium text-brand">{{ $kunjungan->detailPemeriksaan->tekanan_darah ?? '—' }}</p>
                        </div>
                        <div class="rounded-2xl bg-white p-4 ring-1 ring-brand/10">
                            <p class="text-xs text-brand-muted">Kondisi</p>
                            <p class="mt-1 text-sm font-medium text-brand">{{ $kunjungan->detailPemeriksaan->kondisi_siswa ?? '—' }}</p>
                        </div>
                    </div>
                    @if ($kunjungan->detailPemeriksaan->tindakan)
                        <p class="mt-4 text-sm text-brand"><span class="font-medium">Tindakan:</span> {{ $kunjungan->detailPemeriksaan->tindakan }}</p>
                    @endif
                    @if ($kunjungan->detailPemeriksaan->catatan)
                        <p class="mt-2 text-sm text-brand-muted"><span class="font-medium">Catatan:</span> {{ $kunjungan->detailPemeriksaan->catatan }}</p>
                    @endif
                </div>
            @else
                <p class="mt-5 border-t border-brand/10 pt-4 text-sm text-brand-muted">Belum ada hasil pemeriksaan untuk kunjungan ini.</p>
            @endif

            @if ($kunjungan->daftarObat->isNotEmpty())
                <div class="mt-5 border-t border-brand/10 pt-5">
                    <h3 class="text-sm font-medium text-brand">Obat yang diberikan</h3>
                    <ul class="mt-3 space-y-2">
                        @foreach ($kunjungan->daftarObat as $obat)
                            <li class="rounded-2xl bg-brand-bg px-4 py-3 text-sm text-brand">
                                <span class="font-medium">{{ $obat->nama_obat }}</span>
                                <span class="text-brand-muted">· {{ $obat->pivot->jumlah }} {{ $obat->satuan }}</span>
                                @if ($obat->pivot->aturan_pemberian)
                                    <span class="block mt-1 text-xs text-brand-muted">{{ $obat->pivot->aturan_pemberian }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </article>
    @empty
        <div class="rounded-3xl border border-brand/10 bg-white p-8 text-center">
            <i data-lucide="heart-pulse" class="mx-auto h-8 w-8 text-brand"></i>
            <h2 class="mt-4 text-lg font-medium text-brand">Belum ada riwayat kunjungan</h2>
            <p class="mt-2 text-sm text-brand-muted">
                @if ($siswa)
                    Belum ada kunjungan UKS yang tercatat untukmu.
                @else
                    Data siswa belum terhubung dengan akun ini. Hubungi petugas UKS untuk bantuan.
                @endif
            </p>
        </div>
    @endforelse
</section>
@endsection

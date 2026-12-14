@extends('layouts.dashboard')

@section('title', 'Daftar Kunjungan UKS')

@section('content')
<div class="mb-6">
    <div>
        <h1 class="text-3xl font-medium tracking-tight text-brand sm:text-4xl">Daftar Kunjungan UKS</h1>
        <p class="mt-1.5 text-sm text-brand-muted">Daftarkan kunjunganmu ke UKS secara mandiri dan pantau hasil pemeriksaan.</p>
    </div>
</div>

@if ($siswa)
    <section class="mb-6 rounded-3xl bg-brand-mint p-6 sm:p-7">
        <p class="text-xs font-medium text-brand-muted">Data siswa terhubung</p>
        <h2 class="mt-1 text-xl font-medium text-brand">{{ $siswa->nama_siswa }}</h2>
        <p class="mt-2 text-sm text-brand">
            NIS {{ $siswa->nis }}
            <span class="px-1.5">·</span>{{ $siswa->kelas->nama_kelas ?? 'Kelas belum terdata' }}
            <span class="px-1.5">·</span>{{ $siswa->rayon->nama_rayon ?? 'Rayon belum terdata' }}
        </p>
    </section>

    <section id="form-kunjungan" class="mb-6 rounded-3xl border border-brand/10 bg-white p-6 sm:p-7">
        <div class="mb-4">
            <h2 class="text-xl font-medium text-brand">Input Kunjungan Baru</h2>
            <p class="mt-1 text-xs text-brand-muted sm:text-sm">Data kunjungan akan otomatis terhubung ke akun siswa milikmu.</p>
        </div>

        <form action="{{ route('ruang_siswa.kunjungan.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="tanggal_kunjungan" class="block text-xs font-medium text-brand">Tanggal Kunjungan</label>
                    <input type="date" id="tanggal_kunjungan" name="tanggal_kunjungan" value="{{ old('tanggal_kunjungan', now()->toDateString()) }}" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm text-brand outline-none transition focus:border-brand focus:bg-white">
                </div>
                <div>
                    <label for="waktu_kunjungan" class="block text-xs font-medium text-brand">Waktu Kunjungan</label>
                    <input type="time" id="waktu_kunjungan" name="waktu_kunjungan" value="{{ old('waktu_kunjungan', now()->format('H:i')) }}" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm text-brand outline-none transition focus:border-brand focus:bg-white">
                </div>
            </div>

            <div>
                <label for="keluhan" class="block text-xs font-medium text-brand">Keluhan yang Dirasakan</label>
                <textarea id="keluhan" name="keluhan" rows="3" required placeholder="Tuliskan keluhan kesehatan yang kamu rasakan..." class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm text-brand outline-none transition focus:border-brand focus:bg-white">{{ old('keluhan') }}</textarea>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-brand px-6 py-2.5 text-sm font-medium text-white transition hover:bg-emerald-800">
                    <i data-lucide="plus" class="h-4 w-4"></i> Daftar Kunjungan
                </button>
            </div>
        </form>
    </section>
@else
    <section class="mb-6 rounded-3xl border border-amber-200 bg-amber-50 p-6">
        <h2 class="text-base font-medium text-amber-900">Data siswa belum terhubung</h2>
        <p class="mt-1 text-sm text-amber-800">Akunmu belum terhubung dengan data master siswa sehingga belum dapat mendaftarkan kunjungan. Silakan hubungi admin atau petugas UKS.</p>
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
                <div class="flex flex-wrap items-center gap-2">
                    <span @class([
                        'rounded-full px-3 py-1.5 text-xs font-medium',
                        'bg-brand-mint text-brand' => $kunjungan->detailPemeriksaan !== null,
                        'bg-amber-100 text-amber-800' => $kunjungan->detailPemeriksaan === null,
                    ])>
                        {{ $kunjungan->detailPemeriksaan ? 'Sudah diperiksa' : 'Menunggu pemeriksaan' }}
                    </span>
                    <p class="rounded-full bg-brand-bg px-4 py-1.5 text-xs text-brand-muted">
                        {{ \Illuminate\Support\Str::substr($kunjungan->waktu_kunjungan, 0, 5) }} WIB
                    </p>
                </div>
            </div>

            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl bg-brand-bg p-4">
                    <p class="text-xs text-brand-muted">Keluhan</p>
                    <p class="mt-1 text-sm text-brand">{{ $kunjungan->keluhan }}</p>
                </div>
                <div class="rounded-2xl bg-brand-bg p-4">
                    <p class="text-xs text-brand-muted">Petugas</p>
                    <p class="mt-1 text-sm text-brand">{{ $kunjungan->petugas->nama_petugas ?? 'Menunggu petugas' }}</p>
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

@extends('layouts.dashboard')

@section('title', 'Laporan UKS')

@section('content')
@php
    $filterParams = array_filter([
        'periode' => $periode,
        'id_rayon' => $rayonId,
    ], fn ($value) => filled($value));

    $excelRoute = $tab === 'obat'
        ? route('export.obat.excel')
        : route('export.kunjungan.excel', $filterParams);

    $pdfRoute = $tab === 'obat'
        ? route('export.obat.pdf')
        : route('export.kunjungan.pdf', $filterParams);

    $tabs = [
        'kunjungan' => 'Kunjungan UKS',
        'obat' => 'Persediaan obat',
        'pemberian' => 'Pemberian obat',
    ];
@endphp

<div class="mb-6 flex flex-wrap items-start justify-between gap-4">
    <div>
        <h1 class="text-3xl font-medium tracking-tight text-brand sm:text-4xl">Laporan UKS</h1>
        <p class="mt-1.5 text-sm text-brand-muted">Evaluasi tren layanan dan penggunaan persediaan sekolah.</p>
    </div>

    <div class="flex flex-wrap items-center gap-3">
        <a href="{{ $excelRoute }}"
           class="inline-flex items-center gap-2 rounded-full bg-white px-5 py-2.5 text-xs font-medium text-brand ring-1 ring-brand/10 transition hover:bg-brand-bg">
            <span>Unduh Excel</span>
            <i data-lucide="file-spreadsheet" class="h-3.5 w-3.5"></i>
        </a>
        <a href="{{ $pdfRoute }}"
           class="inline-flex items-center gap-2 rounded-full bg-brand px-5 py-2.5 text-xs font-medium text-white transition hover:bg-emerald-800">
            <span>Cetak PDF</span>
            <i data-lucide="file-text" class="h-3.5 w-3.5"></i>
        </a>
    </div>
</div>

{{-- TAB PILLS --}}
<div class="mb-5 flex flex-wrap gap-2.5">
    @foreach ($tabs as $tabKey => $label)
        <a href="{{ route('laporan.index', array_merge($filterParams, ['tab' => $tabKey])) }}"
           @class([
               'inline-flex items-center rounded-full px-5 py-2.5 text-xs font-medium transition',
               'bg-brand text-white' => $tab === $tabKey,
               'border border-brand/15 bg-white text-brand hover:bg-brand-mint/40' => $tab !== $tabKey,
           ])>
            {{ $label }}
        </a>
    @endforeach
</div>

{{-- FILTER CARD --}}
<section class="mb-6 rounded-3xl border border-brand/10 bg-white p-5 sm:p-6">
    <form action="{{ route('laporan.index') }}" method="GET" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_auto] lg:items-end">
        <input type="hidden" name="tab" value="{{ $tab }}">

        <div>
            <label for="filter-periode" class="block text-xs font-medium text-brand">Periode</label>
            <div class="relative mt-2">
                <select id="filter-periode" name="periode"
                        class="w-full appearance-none rounded-2xl border border-brand/15 bg-white px-4 py-2.5 pr-10 text-sm text-brand-muted outline-none transition focus:border-brand focus:text-brand">
                    <option value="semua" @selected($periode === 'semua')>Semua waktu</option>
                    <option value="bulan_ini" @selected($periode === 'bulan_ini')>{{ $periodeBulanLabel }}</option>
                    <option value="30_hari" @selected($periode === '30_hari')>30 hari terakhir</option>
                    <option value="7_hari" @selected($periode === '7_hari')>7 hari terakhir</option>
                </select>
                <i data-lucide="chevron-down" class="pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-brand"></i>
            </div>
        </div>

        <div>
            <label for="filter-rayon" class="block text-xs font-medium text-brand">Rayon</label>
            <div class="relative mt-2">
                <select id="filter-rayon" name="id_rayon"
                        class="w-full appearance-none rounded-2xl border border-brand/15 bg-white px-4 py-2.5 pr-10 text-sm text-brand-muted outline-none transition focus:border-brand focus:text-brand">
                    <option value="">Semua rayon</option>
                    @foreach ($rayons as $rayon)
                        <option value="{{ $rayon->id_rayon }}" @selected((string) $rayonId === (string) $rayon->id_rayon)>{{ $rayon->nama_rayon }}</option>
                    @endforeach
                </select>
                <i data-lucide="chevron-down" class="pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-brand"></i>
            </div>
        </div>

        <div class="flex items-center gap-2 sm:col-span-2 lg:col-span-1 lg:justify-self-end">
            <button type="submit"
                    class="inline-flex w-full items-center justify-center rounded-full bg-brand px-6 py-2.5 text-xs font-medium text-white transition hover:bg-emerald-800 lg:w-auto">
                Terapkan
            </button>
        </div>
    </form>
</section>

@if ($tab === 'kunjungan')
    {{-- 2 STAT CARDS --}}
    <section class="mb-6 grid gap-4 sm:grid-cols-2">
        <article class="rounded-3xl border border-brand/10 bg-white p-6">
            <i data-lucide="heart" class="h-4 w-4 text-brand"></i>
            <p class="mt-4 text-xs text-brand-muted">Total kunjungan</p>
            <p class="mt-2 text-3xl font-medium tracking-tight text-brand sm:text-4xl">{{ number_format($totalKunjungan, 0, ',', '.') }}</p>
            <p class="mt-3 text-xs text-brand-muted">{{ $periodeGrowthLabel }}</p>
        </article>



        <article class="rounded-3xl border border-brand/10 bg-white p-6">
            <i data-lucide="pill" class="h-4 w-4 text-brand"></i>
            <p class="mt-4 text-xs text-brand-muted">Unit obat diberikan</p>
            <p class="mt-2 text-3xl font-medium tracking-tight text-brand sm:text-4xl">{{ number_format($unitObatDiberikan, 0, ',', '.') }}</p>
            <p class="mt-3 text-xs text-brand-muted">{{ number_format($jumlahTransaksiObat, 0, ',', '.') }} transaksi · {{ number_format($kunjunganDenganObat, 0, ',', '.') }} kunjungan</p>
        </article>


    </section>

    {{-- REKAP KUNJUNGAN PER RAYON --}}
    <section class="mb-6 rounded-3xl border border-brand/10 bg-white p-6 sm:p-7">
        <h2 class="mb-5 text-xl font-medium text-brand">Rekap kunjungan per rayon</h2>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead>
                    <tr class="bg-brand-bg text-xs text-brand-muted">
                        <th class="rounded-l-xl px-4 py-3 font-medium">Rayon</th>
                        <th class="px-4 py-3 font-medium">Jumlah siswa</th>
                        <th class="px-4 py-3 font-medium">Kunjungan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rekapRayon as $baris)
                        <tr class="border-b border-brand/5 last:border-0">
                            <td class="px-4 py-4 font-medium text-brand">{{ $baris['nama_rayon'] }}</td>
                            <td class="px-4 py-4 text-brand-muted">{{ $baris['jumlah_siswa'] }}</td>
                            <td class="px-4 py-4 font-medium text-brand">{{ $baris['total'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-10 text-center text-sm text-brand-muted">Belum ada data rayon untuk filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <p class="mt-5 text-xs text-brand-muted">
            Menampilkan {{ $rekapRayon->count() }} dari {{ $totalRayonCount }} rayon · Total seluruh rayon: {{ number_format($totalKunjungan, 0, ',', '.') }} kunjungan
        </p>
    </section>
@elseif ($tab === 'obat')
    {{-- STAT CARDS PERSEDIAAN --}}
    <section class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <article class="rounded-3xl border border-brand/10 bg-white p-6">
            <i data-lucide="package" class="h-4 w-4 text-brand"></i>
            <p class="mt-4 text-xs text-brand-muted">Jenis obat aktif</p>
            <p class="mt-2 text-3xl font-medium tracking-tight text-brand sm:text-4xl">{{ number_format($totalJenisObat, 0, ',', '.') }}</p>
            <p class="mt-3 text-xs text-brand-muted">Terdaftar di inventaris UKS</p>
        </article>

        <article class="rounded-3xl border border-brand/10 bg-white p-6">
            <i data-lucide="pill" class="h-4 w-4 text-brand"></i>
            <p class="mt-4 text-xs text-brand-muted">Total stok tersedia</p>
            <p class="mt-2 text-3xl font-medium tracking-tight text-brand sm:text-4xl">{{ number_format($totalStokObat, 0, ',', '.') }}</p>
            <p class="mt-3 text-xs text-brand-muted">Akumulasi seluruh satuan obat</p>
        </article>

        <article class="rounded-3xl border border-brand/10 bg-white p-6">
            <i data-lucide="download" class="h-4 w-4 text-brand"></i>
            <p class="mt-4 text-xs text-brand-muted">Total obat masuk</p>
            <p class="mt-2 text-3xl font-medium tracking-tight text-brand sm:text-4xl">{{ number_format($obatMasukCount, 0, ',', '.') }}</p>
            <p class="mt-3 text-xs text-brand-muted">Unit yang pernah diterima</p>
        </article>

        <article class="rounded-3xl border border-brand/10 bg-white p-6">
            <i data-lucide="alert-circle" class="h-4 w-4 text-brand"></i>
            <p class="mt-4 text-xs text-brand-muted">Stok menipis</p>
            <p class="mt-2 text-3xl font-medium tracking-tight text-brand sm:text-4xl">{{ number_format($obatMenipisCount, 0, ',', '.') }}</p>
            <p class="mt-3 text-xs text-brand-muted">Berada di batas minimum atau kurang</p>
        </article>
    </section>

    {{-- TABEL PERSEDIAAN OBAT --}}
    <section class="mb-6 rounded-3xl border border-brand/10 bg-white p-6 sm:p-7">
        <h2 class="mb-5 text-xl font-medium text-brand">Rincian persediaan obat</h2>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead>
                    <tr class="bg-brand-bg text-xs text-brand-muted">
                        <th class="rounded-l-xl px-4 py-3 font-medium">Nama obat</th>
                        <th class="px-4 py-3 font-medium">Kategori</th>
                        <th class="px-4 py-3 font-medium">Stok</th>
                        <th class="px-4 py-3 font-medium">Minimum</th>
                        <th class="px-4 py-3 font-medium">Kedaluwarsa</th>
                        <th class="rounded-r-xl px-4 py-3 font-medium">Kondisi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($obats as $obat)
                        @php($stokTipis = $obat->isStokMenipis())
                        <tr class="border-b border-brand/5 last:border-0">
                            <td class="px-4 py-4 font-medium text-brand">{{ $obat->nama_obat }}</td>
                            <td class="px-4 py-4 text-brand-muted">{{ $obat->kategori->nama_kategori ?? '—' }}</td>
                            <td class="px-4 py-4 font-medium text-brand">{{ number_format($obat->stok_obat, 0, ',', '.') }} {{ $obat->satuan }}</td>
                            <td class="px-4 py-4 text-brand-muted">{{ number_format($obat->stok_minimum, 0, ',', '.') }} {{ $obat->satuan }}</td>
                            <td class="px-4 py-4 text-brand-muted">{{ $obat->expired_date ? \Illuminate\Support\Carbon::parse($obat->expired_date)->locale('id')->translatedFormat('d M Y') : '—' }}</td>
                            <td class="px-4 py-4">
                                <span @class([
                                    'inline-flex rounded-full px-3 py-1 text-xs font-medium',
                                    'bg-amber-100 text-amber-800' => $stokTipis,
                                    'bg-brand-mint text-brand' => ! $stokTipis,
                                ])>
                                    {{ $stokTipis ? 'Stok menipis' : 'Aman' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-sm text-brand-muted">Belum ada data obat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <p class="mt-5 text-xs text-brand-muted">
            Menampilkan {{ $obats->count() }} jenis obat · Total persediaan: {{ number_format($totalStokObat, 0, ',', '.') }} unit
        </p>
    </section>
@else
    {{-- STAT CARDS PEMBERIAN OBAT --}}
    <section class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <article class="rounded-3xl border border-brand/10 bg-white p-6">
            <i data-lucide="clipboard-check" class="h-4 w-4 text-brand"></i>
            <p class="mt-4 text-xs text-brand-muted">Catatan pemberian</p>
            <p class="mt-2 text-3xl font-medium tracking-tight text-brand sm:text-4xl">{{ number_format($jumlahTransaksiObat, 0, ',', '.') }}</p>
            <p class="mt-3 text-xs text-brand-muted">Transaksi obat pada filter ini</p>
        </article>

        <article class="rounded-3xl border border-brand/10 bg-white p-6">
            <i data-lucide="pill" class="h-4 w-4 text-brand"></i>
            <p class="mt-4 text-xs text-brand-muted">Total unit diberikan</p>
            <p class="mt-2 text-3xl font-medium tracking-tight text-brand sm:text-4xl">{{ number_format($unitObatDiberikan, 0, ',', '.') }}</p>
            <p class="mt-3 text-xs text-brand-muted">Akumulasi dosis yang keluar</p>
        </article>

        <article class="rounded-3xl border border-brand/10 bg-white p-6">
            <i data-lucide="heart" class="h-4 w-4 text-brand"></i>
            <p class="mt-4 text-xs text-brand-muted">Kunjungan dengan obat</p>
            <p class="mt-2 text-3xl font-medium tracking-tight text-brand sm:text-4xl">{{ number_format($kunjunganDenganObat, 0, ',', '.') }}</p>
            <p class="mt-3 text-xs text-brand-muted">Dari {{ number_format($totalKunjungan, 0, ',', '.') }} kunjungan</p>
        </article>


    </section>

    {{-- TABEL PEMBERIAN OBAT --}}
    <section class="mb-6 rounded-3xl border border-brand/10 bg-white p-6 sm:p-7">
        <h2 class="mb-5 text-xl font-medium text-brand">Riwayat pemberian obat</h2>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead>
                    <tr class="bg-brand-bg text-xs text-brand-muted">
                        <th class="rounded-l-xl px-4 py-3 font-medium">Tanggal</th>
                        <th class="px-4 py-3 font-medium">Siswa</th>
                        <th class="px-4 py-3 font-medium">Kelas / Rayon</th>
                        <th class="px-4 py-3 font-medium">Obat</th>
                        <th class="px-4 py-3 font-medium">Jumlah</th>
                        <th class="rounded-r-xl px-4 py-3 font-medium">Aturan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarPemberian as $pemberian)
                        <tr class="border-b border-brand/5 last:border-0">
                            <td class="px-4 py-4 text-brand-muted">
                                {{ $pemberian->kunjungan?->tanggal_kunjungan ? \Illuminate\Support\Carbon::parse($pemberian->kunjungan->tanggal_kunjungan)->locale('id')->translatedFormat('d M Y') : '—' }}
                            </td>
                            <td class="px-4 py-4 font-medium text-brand">{{ $pemberian->kunjungan?->siswa?->nama_siswa ?? '—' }}</td>
                            <td class="px-4 py-4 text-brand-muted">
                                {{ $pemberian->kunjungan?->siswa?->kelas?->nama_kelas ?? '—' }}
                                @if ($pemberian->kunjungan?->siswa?->rayon)
                                    <span class="block text-xs text-brand-muted/80">{{ $pemberian->kunjungan->siswa->rayon->nama_rayon }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 font-medium text-brand">{{ $pemberian->obat?->nama_obat ?? '—' }}</td>
                            <td class="px-4 py-4 text-brand-muted">{{ number_format($pemberian->jumlah, 0, ',', '.') }} {{ $pemberian->obat?->satuan }}</td>
                            <td class="px-4 py-4 text-brand-muted">{{ $pemberian->aturan_pemberian ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-sm text-brand-muted">Belum ada catatan pemberian obat untuk filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <p class="mt-5 text-xs text-brand-muted">
            Menampilkan {{ number_format($jumlahTransaksiObat, 0, ',', '.') }} catatan · Total {{ number_format($unitObatDiberikan, 0, ',', '.') }} unit diberikan
        </p>
    </section>
@endif



@endsection

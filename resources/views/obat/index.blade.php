@extends('layouts.dashboard')
@section('title', 'Data Obat')

@section('content')
@php
    $hasObatMasukErrors = $errors->hasAny(['id_obat', 'id_petugas', 'tanggal_masuk', 'jumlah', 'sumber_obat', 'deskripsi']) || old('sumber_obat') !== null;
    $hasActiveFilter = $search !== '' || $kategoriId !== null || $statusStok !== '' || $sort !== 'nama_obat' || $directionMasuk !== 'desc';
@endphp

<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-brand">Data Obat &amp; Stok</h1>
        <p class="text-sm">Kelola data obat, pantau stok, dan catat riwayat obat masuk.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('export.obat.pdf') }}" class="inline-flex items-center gap-1.5 rounded-full bg-white px-4 py-2.5 text-xs font-medium text-brand border border-brand/15">
            <i data-lucide="file-text" class="h-4 w-4"></i> Export PDF
        </a>
        <a href="{{ route('export.obat.excel') }}" class="inline-flex items-center gap-1.5 rounded-full bg-brand-mint px-4 py-2.5 text-xs font-medium text-brand">
            <i data-lucide="file-spreadsheet" class="h-4 w-4"></i> Export Excel
        </a>
        <a href="{{ route('obat.create') }}" class="inline-flex items-center gap-2 rounded-full border border-brand/15 bg-white px-4 py-2.5 text-sm font-medium text-brand hover:bg-brand-bg">
            <i data-lucide="plus" class="h-4 w-4"></i> Tambah Obat
        </a>
        <button type="button" id="btn-toggle-obat-masuk" aria-expanded="{{ $hasObatMasukErrors ? 'true' : 'false' }}" aria-controls="panel-obat-masuk" class="inline-flex items-center gap-2 rounded-full bg-brand px-5 py-2.5 text-sm font-medium text-white transition hover:bg-emerald-800">
            + Obat Masuk
        </button>
    </div>
</div>

{{-- RINGKASAN PERSEDIAAN --}}
<section class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="rounded-3xl bg-white p-5">
        <div class="flex items-center gap-2 text-xs text-brand-muted">
            <i data-lucide="package" class="h-4 w-4 text-brand"></i> Jenis Obat
        </div>
        <p class="mt-3 text-3xl font-medium text-brand">{{ number_format($totalJenisObat, 0, ',', '.') }}</p>
        <p class="mt-1 text-xs text-brand-muted">Item terdaftar di UKS</p>
    </div>
    <div class="rounded-3xl bg-white p-5">
        <div class="flex items-center gap-2 text-xs text-brand-muted">
            <i data-lucide="pill" class="h-4 w-4 text-brand"></i> Total Stok Tersedia
        </div>
        <p class="mt-3 text-3xl font-medium text-brand">{{ number_format($totalStok, 0, ',', '.') }}</p>
        <p class="mt-1 text-xs text-brand-muted">Akumulasi seluruh satuan</p>
    </div>
    <div class="rounded-3xl bg-white p-5">
        <div class="flex items-center gap-2 text-xs text-brand-muted">
            <i data-lucide="download" class="h-4 w-4 text-brand"></i> Total Obat Masuk
        </div>
        <p class="mt-3 text-3xl font-medium text-brand">{{ number_format($totalObatMasuk, 0, ',', '.') }}</p>
        <p class="mt-1 text-xs text-brand-muted">Unit tercatat masuk</p>
    </div>
    <div class="rounded-3xl bg-white p-5">
        <div class="flex items-center gap-2 text-xs text-brand-muted">
            <i data-lucide="alert-circle" class="h-4 w-4 text-brand"></i> Stok Menipis
        </div>
        <p class="mt-3 text-3xl font-medium text-brand">{{ number_format($stokMenipisCount, 0, ',', '.') }}</p>
        <p class="mt-1 text-xs text-brand-muted">Perlu penambahan stok</p>
    </div>
</section>

{{-- FORM INPUT OBAT MASUK (TOGGLEABLE) --}}
<section id="panel-obat-masuk" class="{{ $hasObatMasukErrors ? '' : 'hidden ' }}mb-6 rounded-3xl border border-brand/15 bg-white p-6">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h2 class="text-lg font-bold text-brand">Catat Obat Masuk</h2>
            <p class="mt-1 text-xs text-brand-muted">Stok obat akan bertambah otomatis setelah data obat masuk disimpan.</p>
        </div>
        <button type="button" id="btn-close-obat-masuk" class="rounded-full border border-brand/15 px-3.5 py-1.5 text-xs font-medium text-brand hover:bg-brand-bg">
            Tutup
        </button>
    </div>

    <form id="form-obat-masuk" action="{{ route('obat_masuk.store') }}" method="POST" class="mt-5 grid gap-4 md:grid-cols-2">
        @csrf
        <div>
            <label for="obat_masuk_id_obat" class="block text-xs font-medium text-brand">Pilihan Obat</label>
            <select id="obat_masuk_id_obat" name="id_obat" required class="mt-1.5 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2.5 text-sm outline-none focus:border-brand">
                <option value="">Pilih Obat</option>
                @foreach ($allObat as $item)
                    <option value="{{ $item->id_obat }}" @selected(old('id_obat') == $item->id_obat)>
                        {{ $item->nama_obat }} (Stok: {{ $item->stok_obat }} {{ $item->satuan }})
                    </option>
                @endforeach
            </select>
        </div>

        @if ($petugasAktif)
            <input type="hidden" name="id_petugas" value="{{ $petugasAktif->id_petugas }}">
            <div class="flex items-end">
                <div class="w-full rounded-2xl bg-brand-mint/60 px-4 py-3 text-xs text-brand">
                    Petugas penerima: <strong>{{ $petugasAktif->nama_petugas }}</strong>
                </div>
            </div>
        @else
            <div>
                <label for="obat_masuk_id_petugas" class="block text-xs font-medium text-brand">Petugas UKS</label>
                <select id="obat_masuk_id_petugas" name="id_petugas" required class="mt-1.5 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2.5 text-sm outline-none focus:border-brand">
                    <option value="">Pilih Petugas</option>
                    @foreach ($petugas as $item)
                        <option value="{{ $item->id_petugas }}" @selected(old('id_petugas') == $item->id_petugas)>{{ $item->nama_petugas }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <div>
            <label for="obat_masuk_tanggal" class="block text-xs font-medium text-brand">Tanggal Masuk</label>
            <input type="date" id="obat_masuk_tanggal" name="tanggal_masuk" value="{{ old('tanggal_masuk', now()->toDateString()) }}" required class="mt-1.5 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2.5 text-sm outline-none focus:border-brand">
        </div>

        <div>
            <label for="obat_masuk_jumlah" class="block text-xs font-medium text-brand">Jumlah Masuk</label>
            <input type="number" min="1" id="obat_masuk_jumlah" name="jumlah" value="{{ old('jumlah', 1) }}" required class="mt-1.5 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2.5 text-sm outline-none focus:border-brand">
        </div>

        <div>
            <label for="obat_masuk_sumber" class="block text-xs font-medium text-brand">Sumber Obat</label>
            <input type="text" id="obat_masuk_sumber" name="sumber_obat" value="{{ old('sumber_obat') }}" required placeholder="Contoh: Dinas Kesehatan / Dana BOS" class="mt-1.5 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2.5 text-sm outline-none focus:border-brand">
        </div>

        <div>
            <label for="obat_masuk_deskripsi" class="block text-xs font-medium text-brand">Deskripsi (Opsional)</label>
            <input type="text" id="obat_masuk_deskripsi" name="deskripsi" value="{{ old('deskripsi') }}" placeholder="Catatan tambahan pengadaan obat..." class="mt-1.5 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2.5 text-sm outline-none focus:border-brand">
        </div>

        <div class="flex flex-wrap items-center justify-end gap-3 md:col-span-2">
            <button type="button" id="btn-cancel-obat-masuk" class="rounded-full border border-brand/15 bg-white px-5 py-2.5 text-xs font-medium text-brand hover:bg-brand-bg">
                Batal
            </button>
            <button type="submit" class="rounded-full bg-brand px-6 py-2.5 text-sm font-medium text-white transition hover:bg-emerald-800">
                Simpan &amp; Tambah Stok
            </button>
        </div>
    </form>
</section>

{{-- TABEL DATA OBAT DAN RIWAYAT OBAT MASUK --}}
<section class="rounded-3xl bg-white p-4 sm:p-6">
    <form method="GET" action="{{ route('obat.index') }}" class="mb-5 flex flex-wrap items-center gap-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama obat, kategori, atau sumber masuk..." class="w-full max-w-xs rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2 text-sm outline-none focus:border-brand">

        <select name="id_kategori" class="rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2 text-sm outline-none">
            <option value="">Semua Kategori</option>
            @foreach ($kategoris as $kategori)
                <option value="{{ $kategori->id_kategori }}" @selected((string) $kategoriId === (string) $kategori->id_kategori)>{{ $kategori->nama_kategori }}</option>
            @endforeach
        </select>

        <select name="status_stok" class="rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2 text-sm outline-none">
            <option value="">Semua Status Stok</option>
            <option value="menipis" @selected($statusStok === 'menipis')>Stok Menipis</option>
            <option value="aman" @selected($statusStok === 'aman')>Stok Aman</option>
        </select>

        <select name="sort" class="rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2 text-sm outline-none">
            <option value="nama_obat" @selected($sort === 'nama_obat')>Urut Nama</option>
            <option value="stok_obat" @selected($sort === 'stok_obat')>Urut Stok</option>
            <option value="expired_date" @selected($sort === 'expired_date')>Urut Kedaluwarsa</option>
        </select>

        <select name="direction_masuk" class="rounded-2xl border border-brand/15 bg-brand-bg px-4 py-2 text-sm outline-none">
            <option value="desc" @selected($directionMasuk === 'desc')>Riwayat Masuk Terbaru</option>
            <option value="asc" @selected($directionMasuk === 'asc')>Riwayat Masuk Terlama</option>
        </select>

        <button type="submit" class="rounded-full bg-brand-mint px-5 py-2 text-sm font-medium text-brand">Terapkan</button>

        @if ($hasActiveFilter)
            <a href="{{ route('obat.index') }}" class="rounded-full border border-brand/15 px-4 py-2 text-xs font-medium text-brand-muted hover:text-brand">Reset</a>
        @endif
    </form>

    <style>
        .obat-table.dataTable {
            width: 100% !important;
            margin: 0 !important;
            border-collapse: separate !important;
            border-spacing: 0;
            border: 0 !important;
        }
        .obat-table.dataTable thead th {
            padding: 0.875rem 1rem !important;
            border-bottom: 1px solid rgba(7, 94, 61, 0.12) !important;
            background: #f7f9f5;
            white-space: nowrap;
        }
        .obat-table.dataTable tbody td {
            padding: 1rem !important;
            border-top: 0 !important;
            border-bottom: 1px solid rgba(7, 94, 61, 0.08) !important;
            vertical-align: middle;
        }
        .obat-table.dataTable.no-footer {
            border-bottom: 0 !important;
        }
    </style>

    <div class="overflow-x-auto">
        <table class="datatable obat-table w-full min-w-[900px] text-left text-sm">
            <thead class="bg-brand-bg/70">
                <tr class="border-b border-brand/10 text-[11px] uppercase tracking-wide text-brand">
                    <th class="min-w-[220px] px-4 py-3.5">Obat</th>
                    <th class="w-40 px-4 py-3.5">Ketersediaan</th>
                    <th class="min-w-[300px] px-4 py-3.5">Riwayat Obat Masuk</th>
                    <th class="w-44 px-4 py-3.5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($obat as $item)
                    @php
                        $riwayatMasuk = $item->obatMasuk;
                        $totalMasukObat = $riwayatMasuk->sum('jumlah');
                    @endphp
                    <tr class="border-b border-brand/5 align-middle transition-colors hover:bg-brand-bg/40">
                        <td class="px-4 py-4">
                            <p class="font-semibold text-brand">{{ $item->nama_obat }}</p>
                            <p class="mt-1 text-xs text-brand-muted">{{ $item->kategori->nama_kategori ?? 'Tanpa kategori' }}</p>
                            <p class="mt-1 text-[11px] text-brand-muted">Kedaluwarsa {{ \Illuminate\Support\Carbon::parse($item->expired_date)->format('d/m/Y') }}</p>
                            @if ($item->deskripsi)
                                <p class="mt-1.5 text-xs text-brand-muted">{{ \Illuminate\Support\Str::limit($item->deskripsi, 70) }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <p class="text-base font-semibold text-brand">{{ number_format($item->stok_obat, 0, ',', '.') }} <span class="text-xs font-normal text-brand-muted">{{ $item->satuan }}</span></p>
                            <span class="mt-1 inline-flex rounded-full px-2.5 py-1 text-[11px] font-medium {{ $item->isStokMenipis() ? 'bg-amber-100 text-amber-800' : 'bg-brand-mint text-brand' }}">
                                {{ $item->isStokMenipis() ? 'Stok menipis' : 'Stok aman' }}
                            </span>
                            <p class="mt-1 text-[11px] text-brand-muted">Minimum {{ number_format($item->stok_minimum, 0, ',', '.') }} {{ $item->satuan }}</p>
                        </td>
                        <td class="min-w-[300px] px-4 py-4">
                            @if ($riwayatMasuk->isEmpty())
                                <p class="text-xs text-brand-muted">Belum ada transaksi masuk.</p>
                            @else
                                <details class="group">
                                    <summary class="flex cursor-pointer list-none flex-wrap items-center justify-between gap-2 rounded-xl bg-brand-bg px-3 py-2 text-xs hover:bg-brand-mint/60">
                                    <span class="font-medium text-brand">
                                        +{{ number_format($totalMasukObat, 0, ',', '.') }} {{ $item->satuan }} total
                                    </span>
                                    <span class="text-brand-muted">{{ $riwayatMasuk->count() }} transaksi · Lihat</span>
                                    </summary>

                                <div class="mt-2 space-y-2">
                                    @foreach ($riwayatMasuk->take(2) as $masuk)
                                        <div class="flex items-start justify-between gap-3 rounded-2xl bg-brand-bg px-3.5 py-2.5 text-xs">
                                            <div>
                                                <p class="font-medium text-brand">
                                                    +{{ number_format($masuk->jumlah, 0, ',', '.') }} {{ $item->satuan }}
                                                    <span class="font-normal text-brand-muted">· {{ \Illuminate\Support\Carbon::parse($masuk->tanggal_masuk)->format('d/m/Y') }}</span>
                                                </p>
                                                <p class="mt-0.5 text-brand-muted">
                                                    {{ $masuk->sumber_obat }} · {{ $masuk->petugas->nama_petugas ?? '-' }}
                                                </p>
                                                @if ($masuk->deskripsi)
                                                    <p class="mt-0.5 text-[11px] text-brand-muted/80">{{ $masuk->deskripsi }}</p>
                                                @endif
                                            </div>
                                            <div class="flex shrink-0 items-center gap-1.5">
                                                <a href="{{ route('obat_masuk.edit', $masuk->id_obat_masuk) }}" class="rounded-full bg-white px-2.5 py-1 text-[11px] font-medium text-brand ring-1 ring-brand/10 hover:bg-brand-mint/40">Edit</a>
                                                <form action="{{ route('obat_masuk.destroy', $masuk->id_obat_masuk) }}" method="POST" onsubmit="return confirm('Hapus catatan obat masuk ini? Stok akan dikurangi kembali.')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="rounded-full bg-red-50 px-2.5 py-1 text-[11px] font-medium text-red-700">Hapus</button>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach

                                    @if ($riwayatMasuk->count() > 2)
                                        <div id="riwayat-extra-{{ $item->id_obat }}" class="hidden space-y-2">
                                            @foreach ($riwayatMasuk->slice(2) as $masuk)
                                                <div class="flex items-start justify-between gap-3 rounded-2xl bg-brand-bg px-3.5 py-2.5 text-xs">
                                                    <div>
                                                        <p class="font-medium text-brand">
                                                            +{{ number_format($masuk->jumlah, 0, ',', '.') }} {{ $item->satuan }}
                                                            <span class="font-normal text-brand-muted">· {{ \Illuminate\Support\Carbon::parse($masuk->tanggal_masuk)->format('d/m/Y') }}</span>
                                                        </p>
                                                        <p class="mt-0.5 text-brand-muted">
                                                            {{ $masuk->sumber_obat }} · {{ $masuk->petugas->nama_petugas ?? '-' }}
                                                        </p>
                                                        @if ($masuk->deskripsi)
                                                            <p class="mt-0.5 text-[11px] text-brand-muted/80">{{ $masuk->deskripsi }}</p>
                                                        @endif
                                                    </div>
                                                    <div class="flex shrink-0 items-center gap-1.5">
                                                        <a href="{{ route('obat_masuk.edit', $masuk->id_obat_masuk) }}" class="rounded-full bg-white px-2.5 py-1 text-[11px] font-medium text-brand ring-1 ring-brand/10 hover:bg-brand-mint/40">Edit</a>
                                                        <form action="{{ route('obat_masuk.destroy', $masuk->id_obat_masuk) }}" method="POST" onsubmit="return confirm('Hapus catatan obat masuk ini? Stok akan dikurangi kembali.')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="rounded-full bg-red-50 px-2.5 py-1 text-[11px] font-medium text-red-700">Hapus</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>

                                        <button type="button"
                                            data-toggle-target="riwayat-extra-{{ $item->id_obat }}"
                                            data-count="{{ $riwayatMasuk->count() - 2 }}"
                                            class="btn-toggle-riwayat text-xs font-medium text-brand hover:underline">
                                            Lihat {{ $riwayatMasuk->count() - 2 }} riwayat lainnya
                                        </button>
                                    @endif
                                </div>
                                </details>
                            @endif
                        </td>
                        <td class="px-4 py-4">
                            <div class="ml-auto grid w-full min-w-[132px] max-w-[144px] gap-2">
                                <div class="grid grid-cols-2 gap-2">
                                    <a href="{{ route('obat.edit', $item->id_obat) }}" class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-brand-mint px-2 py-2 text-xs font-medium text-brand transition hover:bg-brand-mint/70 focus:outline-none focus:ring-2 focus:ring-brand/20">
                                        <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                        <span>Edit</span>
                                    </a>
                                    <form action="{{ route('obat.destroy', $item->id_obat) }}" method="POST" onsubmit="return confirm('Hapus data obat ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl bg-red-50 px-2 py-2 text-xs font-medium text-red-700 transition hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-200">
                                            <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>

<script>
    (() => {
        const panel = document.getElementById('panel-obat-masuk');
        const toggleBtn = document.getElementById('btn-toggle-obat-masuk');
        const closeBtn = document.getElementById('btn-close-obat-masuk');
        const cancelBtn = document.getElementById('btn-cancel-obat-masuk');
        const selectObat = document.getElementById('obat_masuk_id_obat');
        const jumlahInput = document.getElementById('obat_masuk_jumlah');

        const openPanel = (obatId = null) => {
            if (!panel) return;
            panel.classList.remove('hidden');
            toggleBtn?.setAttribute('aria-expanded', 'true');
            if (obatId && selectObat) {
                selectObat.value = obatId;
            }
            panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
            (obatId ? jumlahInput : selectObat)?.focus();
        };

        const closePanel = () => {
            if (!panel) return;
            panel.classList.add('hidden');
            toggleBtn?.setAttribute('aria-expanded', 'false');
        };

        toggleBtn?.addEventListener('click', () => {
            if (panel?.classList.contains('hidden')) {
                openPanel();
            } else {
                closePanel();
            }
        });

        closeBtn?.addEventListener('click', closePanel);
        cancelBtn?.addEventListener('click', closePanel);

        if (window.location.hash === '#form-obat-masuk') {
            openPanel();
        }

        // Event delegation agar tetap berfungsi pada seluruh halaman pagination DataTables
        document.addEventListener('click', (event) => {
            const selectButton = event.target.closest('.btn-pilih-obat-masuk');
            if (selectButton) {
                openPanel(selectButton.dataset.selectObat);
                return;
            }

            const riwayatButton = event.target.closest('.btn-toggle-riwayat');
            if (riwayatButton) {
                const target = document.getElementById(riwayatButton.dataset.toggleTarget);
                if (!target) return;
                const isHidden = target.classList.toggle('hidden');
                riwayatButton.textContent = isHidden
                    ? 'Lihat ' + riwayatButton.dataset.count + ' riwayat lainnya'
                    : 'Sembunyikan riwayat lainnya';
            }
        });
    })();
</script>
@endsection

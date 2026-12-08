<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - MEDISPACE</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"DM Sans"', 'sans-serif'] },
                    colors: {
                        brand: { DEFAULT: '#075E3D', mint: '#E4EEE4', bg: '#F7F9F5', muted: '#5B6B62' }
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            border: 1px solid rgba(7, 94, 61, 0.15);
            border-radius: 0.75rem;
            padding: 0.35rem 0.65rem;
            background: #F7F9F5;
            font-size: 0.875rem;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #075E3D !important;
            color: #fff !important;
            border: 1px solid #075E3D !important;
            border-radius: 0.5rem;
        }
    </style>
</head>
<body class="bg-brand-bg font-sans text-brand-muted antialiased">
@php
    $currentUser = auth()->user();
    $role = $currentUser->role;
    $navLink = fn (bool $active) => $active
        ? 'flex items-center gap-2.5 rounded-xl bg-brand-mint px-3 py-2 font-medium text-brand'
        : 'flex items-center gap-2.5 rounded-xl px-3 py-2 text-brand-muted hover:bg-brand-mint/50 hover:text-brand';
@endphp

<div class="flex min-h-screen flex-col lg:flex-row">

    {{-- SIDEBAR --}}
    <aside class="flex w-full shrink-0 flex-col border-b border-brand/10 bg-white p-6 lg:w-64 lg:border-b-0 lg:border-r">
        <div>
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-2xl font-bold text-brand">
                <i data-lucide="plus" class="h-5 w-5"></i> medispace
            </a>
            <p class="mt-2 text-[10px] font-bold uppercase tracking-wider text-brand-muted/70">
                {{ $role === 'siswa' ? 'Ruang Siswa' : 'School Health Workspace' }}
            </p>
        </div>

        <nav class="mt-6 flex-1 space-y-5 text-sm">
            @if ($role === 'siswa')
                <ul class="space-y-1">
                    <li>
                        <a href="{{ route('dashboard') }}" class="{{ $navLink(request()->routeIs('dashboard')) }}">
                            <i data-lucide="layout-grid" class="h-4 w-4"></i> Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('ruang_siswa.riwayat') }}" class="{{ $navLink(request()->routeIs('ruang_siswa.riwayat')) }}">
                            <i data-lucide="heart" class="h-4 w-4"></i> Riwayat Kunjungan
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('ruang_siswa.bmi') }}" class="{{ $navLink(request()->routeIs('ruang_siswa.bmi')) }}">
                            <i data-lucide="activity" class="h-4 w-4"></i> Kalkulator BMI
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('ruang_siswa.makan') }}" class="{{ $navLink(request()->routeIs('ruang_siswa.makan')) }}">
                            <i data-lucide="utensils" class="h-4 w-4"></i> Pola Makan Sehat
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('profil.index') }}" class="{{ $navLink(request()->routeIs('profil.*')) }}">
                            <i data-lucide="user" class="h-4 w-4"></i> Profil Saya
                        </a>
                    </li>
                </ul>

                <div class="rounded-2xl bg-brand-mint/70 p-4 text-xs">
                    <div class="flex items-center gap-2 font-bold text-brand">
                        <i data-lucide="shield-check" class="h-4 w-4"></i> Ruang pribadimu
                    </div>
                    <p class="mt-1.5 leading-relaxed">Hanya riwayat dan pemeriksaan milikmu yang ditampilkan.</p>
                </div>

                <div class="px-1 text-xs">
                    <p class="font-medium text-brand">Butuh bantuan?</p>
                    <p class="mt-1 leading-relaxed">Sampaikan pada guru atau datang ke UKS jika merasa kurang sehat.</p>
                </div>
            @else
                {{-- ADMIN & PETUGAS --}}
                <div>
                    <p class="px-3 text-[10px] font-bold uppercase tracking-wider text-brand-muted/60">Overview</p>
                    <ul class="mt-2 space-y-1">
                        <li>
                            <a href="{{ route('dashboard') }}" class="{{ $navLink(request()->routeIs('dashboard')) }}">
                                <i data-lucide="layout-grid" class="h-4 w-4"></i> Dashboard
                            </a>
                        </li>
                    </ul>
                </div>

                @if ($role === 'admin')
                <div>
                    <p class="px-3 text-[10px] font-bold uppercase tracking-wider text-brand-muted/60">
                        {{ $role === 'admin' ? 'Data Master' : 'Data Sekolah' }}
                    </p>
                    <ul class="mt-2 space-y-1">
                        @if ($role === 'admin')
                            <li>
                                <a href="{{ route('petugas.index') }}" class="{{ $navLink(request()->routeIs('petugas.*')) }}">
                                    <i data-lucide="shield-check" class="h-4 w-4"></i> Petugas
                                </a>
                            </li>
                        @endif
                        <li>
                            <a href="{{ route('siswa.index') }}" class="{{ $navLink(request()->routeIs('siswa.*')) }}">
                                <i data-lucide="users" class="h-4 w-4"></i> Data Siswa
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('kelas.index') }}" class="{{ $navLink(request()->routeIs('kelas.*')) }}">
                                <i data-lucide="school" class="h-4 w-4"></i> Kelas
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('rayon.index') }}" class="{{ $navLink(request()->routeIs('rayon.*')) }}">
                                <i data-lucide="map-pin" class="h-4 w-4"></i> Rayon
                            </a>
                        </li>
                    </ul>
                </div>
                @endif

                <div>
                    <p class="px-3 text-[10px] font-bold uppercase tracking-wider text-brand-muted/60">Layanan UKS</p>
                    <ul class="mt-2 space-y-1">
                        <li>
                            <a href="{{ route('kunjungan.index') }}" class="{{ $navLink(request()->routeIs('kunjungan.*')) }}">
                                <i data-lucide="heart" class="h-4 w-4"></i> Kunjungan UKS
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('detail_pemeriksaan.index') }}" class="{{ $navLink(request()->routeIs('detail_pemeriksaan.*')) }}">
                                <i data-lucide="activity" class="h-4 w-4"></i> Pemeriksaan
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <p class="px-3 text-[10px] font-bold uppercase tracking-wider text-brand-muted/60">Persediaan</p>
                    <ul class="mt-2 space-y-1">
                        <li>
                            <a href="{{ route('obat.index') }}" class="{{ $navLink(request()->routeIs('obat.*')) }}">
                                <i data-lucide="pill" class="h-4 w-4"></i> Data Obat
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('kategori_obat.index') }}" class="{{ $navLink(request()->routeIs('kategori_obat.*')) }}">
                                <i data-lucide="package" class="h-4 w-4"></i> Kategori Obat
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('obat_masuk.index') }}" class="{{ $navLink(request()->routeIs('obat_masuk.*')) }}">
                                <i data-lucide="download" class="h-4 w-4"></i> Obat Masuk
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('obat_diberikan.index') }}" class="{{ $navLink(request()->routeIs('obat_diberikan.*')) }}">
                                <i data-lucide="upload" class="h-4 w-4"></i> Obat Diberikan
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('laporan.index') }}" class="{{ $navLink(request()->routeIs('laporan.*')) }}">
                                <i data-lucide="bar-chart-2" class="h-4 w-4"></i> Laporan
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <p class="px-3 text-[10px] font-bold uppercase tracking-wider text-brand-muted/60">Akun</p>
                    <ul class="mt-2 space-y-1">
                        <li>
                            <a href="{{ route('profil.index') }}" class="{{ $navLink(request()->routeIs('profil.*')) }}">
                                <i data-lucide="user" class="h-4 w-4"></i> Profil Saya
                            </a>
                        </li>
                    </ul>
                </div>
            @endif
        </nav>

        <form action="{{ route('logout') }}" method="POST" class="mt-6 pt-4 border-t border-brand/10">
            @csrf
            <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-full border border-brand/15 px-4 py-2 text-xs font-medium text-brand hover:bg-brand hover:text-white transition">
                <i data-lucide="log-out" class="h-3.5 w-3.5"></i> Keluar
            </button>
        </form>
    </aside>

    {{-- AREA KONTEN --}}
    <div class="flex flex-1 flex-col">
        {{-- TOPBAR --}}
        <header class="flex flex-wrap items-center justify-between gap-4 px-6 pt-5 pb-2 sm:px-8">
            @if ($role === 'siswa')
            @endif

            <div class="ml-auto flex items-center gap-4 text-xs">
                <a href="{{ route('profil.index') }}" class="flex items-center gap-2 rounded-full bg-white px-4 py-2 ring-1 ring-brand/10">
                    <span class="font-medium text-brand">{{ $currentUser->name }}</span>
                    <span class="text-brand-muted">· {{ $role === 'admin' ? 'Admin UKS' : ($role === 'petugas' ? 'Petugas UKS' : 'Siswa') }}</span>
                </a>
            </div>
        </header>

        <main class="flex-1 p-6 sm:p-8 pt-4">
            @if (session('success'))
                <div class="mb-6 rounded-2xl bg-brand-mint px-5 py-3.5 text-sm font-medium text-brand">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-2xl bg-red-50 px-5 py-3.5 text-sm text-red-700">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
    lucide.createIcons();
    $(function () {
        if ($('.datatable').length) {
            $('.datatable').DataTable({
                pageLength: 10,
                ordering: false,
                language: {
                    search: 'Filter cepat:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                    infoEmpty: 'Belum ada data',
                    zeroRecords: 'Data tidak ditemukan',
                    paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
                }
            });
        }
    });
</script>
</body>
</html>

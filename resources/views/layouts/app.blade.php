<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'MEDISPACE') - Layanan UKS SMK Wikrama Bogor</title>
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
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-brand-bg font-sans text-brand-muted antialiased">
<div class="mx-auto max-w-[1440px] space-y-6 p-4 sm:p-8">

    {{-- NAVBAR --}}
    <header class="flex items-center justify-between rounded-3xl bg-white px-6 py-4">
        <a href="{{ route('home') }}" class="flex items-center gap-2 text-2xl font-bold text-brand">
            <i data-lucide="plus" class="h-5 w-5"></i> medispace
        </a>
        <div class="flex items-center gap-2">
            @auth
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 rounded-full bg-brand px-5 py-2.5 text-sm text-white">Dashboard</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 rounded-full bg-brand-mint px-5 py-2.5 text-sm font-medium text-brand">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="flex items-center gap-2 rounded-full bg-brand-mint px-5 py-2.5 text-sm font-medium text-brand">Masuk</a>
                <a href="{{ route('register') }}" class="flex items-center gap-2 rounded-full bg-brand px-5 py-2.5 text-sm text-white">Daftar</a>
            @endauth
        </div>
    </header>

    @if (session('success'))
        <div class="rounded-2xl bg-brand-mint px-6 py-4 text-sm font-medium text-brand">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')

    {{-- FOOTER --}}
    <footer class="rounded-3xl bg-brand p-8 text-sm text-white/80 sm:p-12">
        <div class="grid gap-10 md:grid-cols-2">
            <div>
                <p class="flex items-center gap-1 text-3xl font-bold text-white"><i data-lucide="plus" class="h-6 w-6"></i> medispace</p>
                <p class="mt-4">Ruang sehat, untuk setiap siswa.<br>Platform pengelolaan UKS SMK Wikrama Bogor.</p>
            </div>
            <div>
                <p class="font-bold text-white">Terhubung</p>
                <ul class="mt-4 space-y-1">
                    <li>uks@smkwikrama.sch.id</li>
                    <li>Senin–Jumat, 07.00–16.00</li>
                    <li>Bogor, Jawa Barat</li>
                </ul>
            </div>
        </div>
        <div class="mt-10 flex flex-wrap justify-between gap-2 text-xs">
            <p>© {{ date('Y') }} MEDISPACE. Peduli kesehatan, dukung masa depan.</p>
            <p>Kebijakan privasi &nbsp;•&nbsp; Syarat penggunaan</p>
        </div>
    </footer>
</div>
<script>lucide.createIcons();</script>
</body>
</html>

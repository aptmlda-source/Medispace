<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - MEDISPACE</title>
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
@php $role = old('role', 'admin'); @endphp

<div class="grid min-h-screen gap-6 p-4 sm:p-6 lg:grid-cols-[1fr_1fr]">

    {{-- PANEL KIRI --}}
    <section class="flex flex-col rounded-[2rem] bg-gradient-to-br from-[#E4EEE4] to-[#B7DDBB] p-8 sm:p-12">
        <a href="{{ route('home') }}" class="flex items-center gap-2 text-3xl font-bold text-brand">
            <i data-lucide="plus" class="h-6 w-6"></i> medispace
        </a>

        <div class="mt-16 lg:mt-20">
            <p class="text-xs font-bold uppercase text-brand">Ruang kesehatan sekolah</p>
            <h1 class="mt-8 text-5xl font-medium leading-tight tracking-tight text-brand sm:text-6xl">Selamat datang di ruang yang lebih peduli.</h1>
            <p class="mt-8 max-w-md text-lg text-brand-muted">Satu tempat untuk layanan UKS yang terhubung, tertata, dan berpusat pada siswa.</p>
        </div>

        <div class="mt-10 rounded-3xl bg-white p-7">
            <i data-lucide="shield-check" class="h-7 w-7 text-brand"></i>
            <p class="mt-5 text-2xl font-medium leading-snug text-brand">Informasi terjaga.<br>Kepedulian berlanjut.</p>
            <p class="mt-4 text-sm">Akses sesuai peran membantu melindungi data kesehatan warga sekolah.</p>
        </div>

        <p class="mt-auto pt-10 text-xs text-brand">SMK Wikrama Bogor · Tahun ajaran 2026/2027</p>
    </section>

    {{-- PANEL KANAN --}}
    <section class="flex items-center justify-center px-2 py-10 sm:px-8">
        <div class="w-full max-w-lg">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-brand">
                <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i> Kembali ke beranda
            </a>

            <h2 class="mt-8 text-5xl font-medium leading-tight tracking-tight text-brand">Senang bertemu kembali.</h2>
            <p class="mt-8 text-sm">Masuk untuk melanjutkan ke ruang MEDISPACE.</p>

            <form action="{{ route('login.proses') }}" method="POST" class="mt-6">
                @csrf

                {{-- ERROR --}}
                @if ($errors->any())
                    <div class="mt-6 rounded-2xl bg-red-50 px-5 py-3 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <label for="username" class="mt-8 block text-xs font-medium text-brand">Username/Email</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Masukkan username atau email"
                       class="mt-3 w-full rounded-2xl border border-brand/10 bg-brand-bg px-4 py-3.5 text-sm outline-none focus:border-brand">

                <label for="password" class="mt-6 block text-xs font-medium text-brand">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password"
                       class="mt-3 w-full rounded-2xl border border-brand/10 bg-brand-bg px-4 py-3.5 text-sm outline-none focus:border-brand">

                <div class="mt-6 flex items-center justify-between text-xs">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="remember" class="rounded border-brand/30 text-brand"> Ingat saya
                    </label>
                </div>

                <button type="submit" class="mt-8 flex w-full items-center justify-center gap-2 rounded-full bg-brand px-6 py-3.5 text-sm text-white">
                    Masuk ke MEDISPACE</button>
            </form>

            <p class="mt-8 text-sm text-brand">Belum punya akun? <a href="{{ route('register') }}" class="ml-1 font-medium underline">Daftar sekarang</a></p>
            <p class="mt-8 text-xs">© {{ date('Y') }} MEDISPACE · Akses aman, sesuai peran.</p>
        </div>
    </section>
</div>

<script>
    lucide.createIcons();

    // Ganti tab peran + isi input hidden
    const tabs = document.querySelectorAll('#tab-role button');
    const inputRole = document.getElementById('role');

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            inputRole.value = tab.dataset.role;
            tabs.forEach(t => {
                t.classList.toggle('bg-brand', t === tab);
                t.classList.toggle('text-white', t === tab);
                t.classList.toggle('text-brand', t !== tab);
            });
        });
    });
</script>
</body>
</html>

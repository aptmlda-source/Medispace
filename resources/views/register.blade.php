<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - MEDISPACE</title>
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

<div class="grid min-h-screen gap-6 p-4 sm:p-6 lg:grid-cols-[1fr_1fr]">

    {{-- PANEL KIRI --}}
    <section class="flex flex-col rounded-[2rem] bg-gradient-to-br from-[#E4EEE4] to-[#B7DDBB] p-8 sm:p-12">
        <a href="{{ route('home') }}" class="flex items-center gap-2 text-3xl font-bold text-brand">
            <i data-lucide="plus" class="h-6 w-6"></i> medispace
        </a>

        <div class="mt-16 lg:mt-20">
            <p class="text-xs font-bold uppercase text-brand">Ruang kesehatan sekolah</p>
            <h1 class="mt-8 text-5xl font-medium leading-tight tracking-tight text-brand sm:text-6xl">Bergabung di ruang yang lebih peduli.</h1>
            <p class="mt-8 max-w-md text-lg text-brand-muted">Daftarkan akun siswa Anda untuk terhubung dengan layanan UKS yang tertata, cepat, dan aman.</p>
        </div>

        <div class="mt-10 rounded-3xl bg-white p-7">
            <i data-lucide="user-check" class="h-7 w-7 text-brand"></i>
            <p class="mt-5 text-2xl font-medium leading-snug text-brand">Satu akun siswa.<br>Layanan lebih dekat.</p>
            <p class="mt-4 text-sm">Akun baru otomatis terdaftar sebagai siswa untuk menjaga keamanan akses data kesehatan sekolah.</p>
        </div>

        <p class="mt-auto pt-10 text-xs text-brand">SMK Wikrama Bogor · Tahun ajaran 2026/2027</p>
    </section>

    {{-- PANEL KANAN --}}
    <section class="flex items-center justify-center px-2 py-10 sm:px-8">
        <div class="w-full max-w-lg">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-brand">
                <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i> Kembali ke beranda
            </a>

            <h2 class="mt-8 text-5xl font-medium leading-tight tracking-tight text-brand">Buat akun baru.</h2>
            <p class="mt-6 text-sm">Lengkapi data berikut untuk mendaftar sebagai siswa di MEDISPACE.</p>

            <form action="{{ route('register.proses') }}" method="POST" class="mt-6">
                @csrf

                {{-- ERROR --}}
                @if ($errors->any())
                    <div class="mt-6 rounded-2xl bg-red-50 px-5 py-3 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <label for="name" class="mt-6 block text-xs font-medium text-brand">Nama lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap"
                       required autocomplete="name"
                       class="mt-2.5 w-full rounded-2xl border border-brand/10 bg-brand-bg px-4 py-3.5 text-sm outline-none focus:border-brand">
                @error('name')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror

                <label for="username" class="mt-5 block text-xs font-medium text-brand">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Masukkan username"
                       required autocomplete="username"
                       class="mt-2.5 w-full rounded-2xl border border-brand/10 bg-brand-bg px-4 py-3.5 text-sm outline-none focus:border-brand">
                @error('username')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror

                <label for="password" class="mt-5 block text-xs font-medium text-brand">Password</label>
                <input type="password" id="password" name="password" placeholder="Minimal 8 karakter"
                       required autocomplete="new-password"
                       class="mt-2.5 w-full rounded-2xl border border-brand/10 bg-brand-bg px-4 py-3.5 text-sm outline-none focus:border-brand">
                @error('password')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror

                <label for="password_confirmation" class="mt-5 block text-xs font-medium text-brand">Konfirmasi password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password"
                       required autocomplete="new-password"
                       class="mt-2.5 w-full rounded-2xl border border-brand/10 bg-brand-bg px-4 py-3.5 text-sm outline-none focus:border-brand">

                <button type="submit" class="mt-8 flex w-full items-center justify-center gap-2 rounded-full bg-brand px-6 py-3.5 text-sm font-medium text-white transition hover:opacity-95">
                    Daftar ke MEDISPACE
                </button>
            </form>

            <p class="mt-8 text-sm text-brand">Sudah punya akun? <a href="{{ route('login') }}" class="ml-1 font-medium underline">Masuk sekarang</a></p>
            <p class="mt-8 text-xs">© {{ date('Y') }} MEDISPACE · Akses aman, sesuai peran.</p>
        </div>
    </section>
</div>

<script>
    lucide.createIcons();
</script>
</body>
</html>

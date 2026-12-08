@extends('layouts.dashboard')

@section('title', 'Pola Makan Sehat')

@section('content')
<div class="mb-7">
    <h1 class="text-3xl font-medium tracking-tight text-brand sm:text-4xl">Pola Makan Sehat</h1>
    <p class="mt-2 max-w-3xl text-sm leading-relaxed text-brand-muted">Panduan sederhana untuk membantu memenuhi kebutuhan tubuh selama belajar dan beraktivitas.</p>
</div>

<section class="mb-8 rounded-2xl border border-brand/15 border-l-4 border-l-brand bg-white p-5 sm:p-7">
    <p class="text-xs font-medium uppercase tracking-wide text-brand-muted">Bekal sehat setiap hari</p>
    <h2 class="mt-2 text-xl font-medium leading-snug text-brand sm:text-2xl">Makan beragam, tubuh lebih siap beraktivitas.</h2>
    <p class="mt-3 max-w-3xl text-sm leading-relaxed text-brand-muted">Tidak perlu melewatkan makan atau mengikuti diet ketat. Cobalah memilih makanan beragam dan nikmati waktu makan dengan tenang.</p>
</section>

<section class="mb-8">
    <div class="mb-4">
        <h2 class="text-xl font-medium text-brand">Kenali zat gizi</h2>
        <p class="mt-1 text-sm text-brand-muted">Tubuh memerlukan beragam zat gizi dari berbagai jenis makanan.</p>
    </div>
    <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-5">
        <article class="rounded-2xl border border-brand/15 bg-white p-5">
            <h3 class="font-medium text-brand">Karbohidrat</h3>
            <p class="mt-2 text-sm leading-relaxed text-brand-muted">Sumber energi untuk belajar dan bergerak. Contoh: nasi, jagung, kentang, roti, dan ubi.</p>
        </article>
        <article class="rounded-2xl border border-brand/15 bg-white p-5">
            <h3 class="font-medium text-brand">Protein</h3>
            <p class="mt-2 text-sm leading-relaxed text-brand-muted">Membantu pertumbuhan dan pemeliharaan tubuh. Contoh: telur, ikan, tempe, tahu, dan kacang-kacangan.</p>
        </article>
        <article class="rounded-2xl border border-brand/15 bg-white p-5">
            <h3 class="font-medium text-brand">Vitamin</h3>
            <p class="mt-2 text-sm leading-relaxed text-brand-muted">Mendukung berbagai fungsi tubuh. Dapatkan dari buah dan sayur yang beragam warna.</p>
        </article>
        <article class="rounded-2xl border border-brand/15 bg-white p-5">
            <h3 class="font-medium text-brand">Mineral</h3>
            <p class="mt-2 text-sm leading-relaxed text-brand-muted">Diperlukan tubuh dalam jumlah yang sesuai. Sumbernya antara lain susu, ikan, sayur, dan kacang.</p>
        </article>
        <article class="rounded-2xl border border-brand/15 bg-white p-5 sm:col-span-2 xl:col-span-1">
            <h3 class="font-medium text-brand">Serat</h3>
            <p class="mt-2 text-sm leading-relaxed text-brand-muted">Membantu menjaga pencernaan. Sumbernya sayur, buah, kacang, dan biji-bijian utuh.</p>
        </article>
    </div>
</section>

<section class="mb-8 grid gap-5 xl:grid-cols-[1.4fr_1fr]">
    <div class="rounded-2xl border border-brand/15 bg-white p-5 sm:p-6">
        <div class="mb-5">
            <h2 class="text-xl font-medium text-brand">Contoh menu harian</h2>
            <p class="mt-1 text-sm text-brand-muted">Sesuaikan pilihan dengan makanan yang tersedia dan kebiasaan keluarga.</p>
        </div>
        <div class="space-y-3">
            <article class="rounded-xl border border-brand/10 p-4">
                <h3 class="font-medium text-brand">Sarapan</h3>
                <p class="mt-1 text-sm leading-relaxed text-brand-muted">Nasi atau roti, telur, satu porsi buah, dan air putih.</p>
            </article>
            <article class="rounded-xl border border-brand/10 p-4">
                <h3 class="font-medium text-brand">Makan siang</h3>
                <p class="mt-1 text-sm leading-relaxed text-brand-muted">Nasi, ikan atau tempe, sayur, dan buah jika tersedia.</p>
            </article>
            <article class="rounded-xl border border-brand/10 p-4">
                <h3 class="font-medium text-brand">Makan malam</h3>
                <p class="mt-1 text-sm leading-relaxed text-brand-muted">Kentang, nasi, atau sumber karbohidrat lain, lauk berprotein, dan sayur.</p>
            </article>
        </div>
    </div>

    <div class="rounded-2xl border border-brand/15 bg-brand-mint/50 p-5 sm:p-6">
        <h2 class="text-xl font-medium text-brand">Jadwal makan</h2>
        <p class="mt-1 text-sm text-brand-muted">Contoh waktu yang dapat disesuaikan dengan jadwal sekolah.</p>
        <ol class="mt-5">
            <li class="flex items-center justify-between gap-3 border-b border-brand/15 py-3 first:pt-0">
                <span class="text-sm text-brand">Sarapan</span><time class="text-sm font-medium text-brand">06.00-07.00</time>
            </li>
            <li class="flex items-center justify-between gap-3 border-b border-brand/15 py-3">
                <span class="text-sm text-brand">Makan siang</span><time class="text-sm font-medium text-brand">12.00-13.00</time>
            </li>
            <li class="flex items-center justify-between gap-3 py-3 pb-0">
                <span class="text-sm text-brand">Makan malam</span><time class="text-sm font-medium text-brand">18.00-19.00</time>
            </li>
        </ol>
        <p class="mt-5 border-t border-brand/15 pt-4 text-xs leading-relaxed text-brand-muted">Waktu makan boleh menyesuaikan kegiatan dan kebiasaan di rumah. Usahakan makan teratur dan dengarkan kebutuhan tubuh.</p>
    </div>
</section>

<section class="mb-8 rounded-2xl border border-brand/15 bg-white p-5 sm:p-6">
    <div class="mb-4">
        <h2 class="text-xl font-medium text-brand">Tips makan sehat</h2>
        <p class="mt-1 text-sm text-brand-muted">Kebiasaan kecil yang bisa dicoba secara bertahap.</p>
    </div>
    <ul class="grid gap-3 sm:grid-cols-2">
        <li class="rounded-xl border border-brand/10 px-4 py-3 text-sm leading-relaxed text-brand">Makan beragam, termasuk sayur dan buah.</li>
        <li class="rounded-xl border border-brand/10 px-4 py-3 text-sm leading-relaxed text-brand">Bawa air minum dan minum saat haus.</li>
        <li class="rounded-xl border border-brand/10 px-4 py-3 text-sm leading-relaxed text-brand">Nikmati makan tanpa terburu-buru.</li>
        <li class="rounded-xl border border-brand/10 px-4 py-3 text-sm leading-relaxed text-brand">Jangan melewatkan waktu makan untuk membatasi makanan.</li>
    </ul>
</section>

<section class="rounded-2xl border border-brand/15 bg-white p-5 sm:p-6">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h2 class="text-xl font-medium text-brand">Checklist konsumsi hari ini</h2>
            <p class="mt-1 text-sm text-brand-muted">Catat kebiasaanmu. Checklist tersimpan di browser pada perangkat ini.</p>
        </div>
        <p id="checklist-date" class="rounded-lg bg-brand-mint px-3 py-2 text-xs font-medium text-brand"></p>
    </div>

    <div class="mt-5 grid gap-3 sm:grid-cols-2">
        <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-brand/10 px-4 py-3 text-sm text-brand"><input type="checkbox" data-meal="sarapan" class="h-4 w-4 accent-brand"><span>Saya sarapan hari ini</span></label>
        <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-brand/10 px-4 py-3 text-sm text-brand"><input type="checkbox" data-meal="siang" class="h-4 w-4 accent-brand"><span>Saya makan siang</span></label>
        <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-brand/10 px-4 py-3 text-sm text-brand"><input type="checkbox" data-meal="malam" class="h-4 w-4 accent-brand"><span>Saya makan malam</span></label>
        <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-brand/10 px-4 py-3 text-sm text-brand"><input type="checkbox" data-meal="sayur-buah" class="h-4 w-4 accent-brand"><span>Saya makan sayur atau buah</span></label>
        <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-brand/10 px-4 py-3 text-sm text-brand sm:col-span-2"><input type="checkbox" data-meal="air" class="h-4 w-4 accent-brand"><span>Saya membawa atau minum air putih sepanjang hari</span></label>
    </div>
    <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
        <p id="checklist-progress" class="text-sm text-brand-muted" aria-live="polite"></p>
        <button id="checklist-reset" type="button" class="rounded-lg border border-brand/20 px-4 py-2 text-xs font-medium text-brand transition hover:bg-brand-bg">Kosongkan checklist</button>
    </div>
</section>

<script>
    (() => {
        const checkboxes = [...document.querySelectorAll('[data-meal]')];
        const progress = document.getElementById('checklist-progress');
        const dateLabel = document.getElementById('checklist-date');
        const resetButton = document.getElementById('checklist-reset');
        const today = new Date();
        const dayKey = `${today.getFullYear()}-${String(today.getMonth() + 1).padStart(2, '0')}-${String(today.getDate()).padStart(2, '0')}`;
        const storageKey = `medispace-meal-checklist-${dayKey}`;
        dateLabel.textContent = new Intl.DateTimeFormat('id-ID', { dateStyle: 'full' }).format(today);

        const save = () => {
            const checked = checkboxes.filter((item) => item.checked).map((item) => item.dataset.meal);
            try { localStorage.setItem(storageKey, JSON.stringify(checked)); } catch (_) { /* tetap bisa dipake sementara di halaman */ }
            progress.textContent = `${checked.length} dari ${checkboxes.length} kebiasaan dicatat hari ini.`;
        };

        try {
            const saved = JSON.parse(localStorage.getItem(storageKey) || '[]');
            checkboxes.forEach((item) => { item.checked = saved.includes(item.dataset.meal); });
        } catch (_) { /* mulai dengan checklist kosong kalau penyimpanan tidak tersedia */ }

        checkboxes.forEach((item) => item.addEventListener('change', save));
        resetButton.addEventListener('click', () => {
            checkboxes.forEach((item) => { item.checked = false; });
            save();
        });
        save();
    })();
</script>
@endsection
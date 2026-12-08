@extends('layouts.dashboard')

@section('title', 'Kalkulator BMI')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-medium tracking-tight text-brand sm:text-4xl">Kalkulator BMI</h1>
    <p class="mt-1.5 text-sm text-brand-muted">Hitung indeks massa tubuh dari tinggi dan berat badan.</p>
</div>

<section class="max-w-2xl rounded-3xl border border-brand/10 bg-white p-6 sm:p-8">
    <form id="bmi-form" class="space-y-5">
        <div>
            <label for="berat" class="block text-sm font-medium text-brand">Berat badan (kg)</label>
            <input id="berat" name="berat" type="number" min="1" max="300" step="0.1" required
                   class="mt-2 w-full rounded-2xl border border-brand/15 bg-white px-4 py-3 text-sm text-brand outline-none focus:border-brand"
                   placeholder="Contoh: 52">
        </div>

        <div>
            <label for="tinggi" class="block text-sm font-medium text-brand">Tinggi badan (cm)</label>
            <input id="tinggi" name="tinggi" type="number" min="50" max="250" step="0.1" required
                   class="mt-2 w-full rounded-2xl border border-brand/15 bg-white px-4 py-3 text-sm text-brand outline-none focus:border-brand"
                   placeholder="Contoh: 158">
        </div>

        <button type="submit" class="rounded-full bg-brand px-6 py-3 text-sm font-medium text-white transition hover:bg-emerald-800">
            Hitung BMI
        </button>
    </form>

    <div id="bmi-result" class="mt-6 hidden rounded-2xl bg-brand-mint p-5" aria-live="polite">
        <p class="text-sm text-brand-muted">Hasil perhitungan BMI</p>
        <p id="bmi-value" class="mt-1 text-3xl font-medium text-brand"></p>
        <p class="mt-3 text-sm text-brand">Untuk remaja, angka BMI perlu dinilai dengan mempertimbangkan usia dan jenis kelamin. Mintalah petugas UKS atau tenaga kesehatan membantu membaca hasil ini.</p>
    </div>
</section>

<script>
    document.getElementById('bmi-form').addEventListener('submit', function (event) {
        event.preventDefault();

        const berat = Number(document.getElementById('berat').value);
        const tinggiMeter = Number(document.getElementById('tinggi').value) / 100;

        if (!berat || !tinggiMeter) return;

        const bmi = berat / (tinggiMeter * tinggiMeter);
        document.getElementById('bmi-value').textContent = bmi.toFixed(1);
        document.getElementById('bmi-result').classList.remove('hidden');
    });
</script>
@endsection
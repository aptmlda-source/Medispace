@extends('layouts.dashboard')
@section('title', 'Catat Kunjungan')

@section('content')
<div class="mb-6">
    <a href="{{ route('kunjungan.index') }}" class="text-xs font-medium text-brand">&larr; Kembali ke Data Kunjungan</a>
    <h1 class="mt-2 text-2xl font-bold text-brand">Catat Kunjungan UKS</h1>
</div>

<div class="max-w-xl rounded-3xl bg-white p-6">
    <form action="{{ route('kunjungan.store') }}" method="POST" class="space-y-5">
        @csrf
        <div>
            <label for="siswa_search" class="block text-xs font-medium text-brand">Siswa</label>
            <input type="hidden" id="id_siswa" name="id_siswa" value="{{ old('id_siswa') }}">
            <input type="search" id="siswa_search" autocomplete="off" value="{{ $selectedSiswa ? $selectedSiswa->nama_siswa . ' - ' . $selectedSiswa->nis : '' }}" data-search-url="{{ route('kunjungan.cari_siswa') }}" aria-autocomplete="list" aria-controls="hasil_siswa" aria-expanded="false" placeholder="Ketik nama atau NIS siswa..." class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
            <div id="hasil_siswa" role="listbox" class="relative z-10 mt-1 hidden max-h-64 overflow-y-auto rounded-2xl border border-brand/15 bg-white shadow-lg"></div>
            <p id="siswa_terpilih" class="mt-2 text-xs text-brand">
                @if ($selectedSiswa)
                    Terpilih: {{ $selectedSiswa->nama_siswa }} · NIS {{ $selectedSiswa->nis }} · Kelas {{ $selectedSiswa->kelas->nama_kelas ?? '-' }} · Rayon {{ $selectedSiswa->rayon->nama_rayon ?? '-' }}
                @else
                    Cari lalu pilih satu siswa dari hasil pencarian.
                @endif
            </p>
        </div>

        @if ($petugasAktif)
            <input type="hidden" name="id_petugas" value="{{ $petugasAktif->id_petugas }}">
            <div class="rounded-2xl bg-brand-mint/60 px-4 py-3 text-xs text-brand">
                Petugas pencatat: <strong>{{ $petugasAktif->nama_petugas }}</strong>
            </div>
        @else
            <div>
                <label for="id_petugas" class="block text-xs font-medium text-brand">Petugas UKS</label>
                <select id="id_petugas" name="id_petugas" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
                    <option value="">Pilih Petugas</option>
                    @foreach ($petugas as $item)
                        <option value="{{ $item->id_petugas }}" @selected(old('id_petugas') == $item->id_petugas)>{{ $item->nama_petugas }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="tanggal_kunjungan" class="block text-xs font-medium text-brand">Tanggal Kunjungan</label>
                <input type="date" id="tanggal_kunjungan" name="tanggal_kunjungan" value="{{ old('tanggal_kunjungan', now()->toDateString()) }}" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
            </div>
            <div>
                <label for="waktu_kunjungan" class="block text-xs font-medium text-brand">Waktu Kunjungan</label>
                <input type="time" id="waktu_kunjungan" name="waktu_kunjungan" value="{{ old('waktu_kunjungan', now()->format('H:i')) }}" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">
            </div>
        </div>

        <div>
            <label for="keluhan" class="block text-xs font-medium text-brand">Keluhan</label>
            <textarea id="keluhan" name="keluhan" rows="3" required class="mt-2 w-full rounded-2xl border border-brand/15 bg-brand-bg px-4 py-3 text-sm outline-none focus:border-brand">{{ old('keluhan') }}</textarea>
        </div>

        <button type="submit" class="rounded-full bg-brand px-6 py-3 text-sm font-medium text-white">Simpan &amp; Lanjut Pemeriksaan</button>
    </form>
</div>
<script>
    (() => {
        const input = document.getElementById('siswa_search');
        const selectedId = document.getElementById('id_siswa');
        const results = document.getElementById('hasil_siswa');
        const selectedInfo = document.getElementById('siswa_terpilih');
        const form = input.closest('form');
        let timer;

        const closeResults = () => {
            results.classList.add('hidden');
            input.setAttribute('aria-expanded', 'false');
        };

        const showMessage = (message) => {
            results.replaceChildren();
            const item = document.createElement('div');
            item.className = 'px-4 py-3 text-sm text-brand-muted';
            item.textContent = message;
            results.append(item);
            results.classList.remove('hidden');
            input.setAttribute('aria-expanded', 'true');
        };

        const renderResults = (students) => {
            results.replaceChildren();
            if (!students.length) {
                showMessage('Siswa tidak ditemukan.');
                return;
            }

            students.forEach((student) => {
                const option = document.createElement('button');
                option.type = 'button';
                option.setAttribute('role', 'option');
                option.className = 'block w-full border-b border-brand/5 px-4 py-3 text-left last:border-0 hover:bg-brand-bg focus:bg-brand-bg focus:outline-none';
                const name = document.createElement('span');
                name.className = 'block text-sm font-medium text-brand';
                name.textContent = student.nama_siswa;
                const detail = document.createElement('span');
                detail.className = 'block text-xs text-brand-muted';
                detail.textContent = 'NIS ' + (student.nis || '-') + ' · Kelas ' + (student.nama_kelas || '-') + ' · Rayon ' + (student.nama_rayon || '-');
                option.append(name, detail);
                option.addEventListener('click', () => {
                    selectedId.value = student.id_siswa;
                    input.value = student.nama_siswa + ' - ' + (student.nis || '-');
                    selectedInfo.textContent = 'Terpilih: ' + student.nama_siswa + ' · NIS ' + (student.nis || '-') + ' · Kelas ' + (student.nama_kelas || '-') + ' · Rayon ' + (student.nama_rayon || '-');
                    closeResults();
                });
                results.append(option);
            });

            results.classList.remove('hidden');
            input.setAttribute('aria-expanded', 'true');
        };

        input.addEventListener('input', () => {
            selectedId.value = '';
            selectedInfo.textContent = 'Pilih salah satu siswa dari hasil pencarian.';
            clearTimeout(timer);
            const query = input.value.trim();
            if (query.length < 2) {
                closeResults();
                return;
            }

            timer = setTimeout(async () => {
                showMessage('Mencari siswa...');
                try {
                    const response = await fetch(input.dataset.searchUrl + '?q=' + encodeURIComponent(query), {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (!response.ok) throw new Error('Pencarian gagal');
                    renderResults(await response.json());
                } catch {
                    showMessage('Pencarian siswa gagal. Coba lagi.');
                }
            }, 250);
        });

        form.addEventListener('submit', (event) => {
            if (!selectedId.value) {
                event.preventDefault();
                input.setCustomValidity('Pilih siswa dari hasil pencarian terlebih dahulu.');
                input.reportValidity();
                input.focus();
            }
        });

        input.addEventListener('input', () => input.setCustomValidity(''));
        document.addEventListener('click', (event) => {
            if (!results.contains(event.target) && event.target !== input) closeResults();
        });
    })();
</script>
@endsection

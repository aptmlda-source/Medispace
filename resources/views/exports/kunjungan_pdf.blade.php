<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kunjungan UKS - MEDISPACE</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #1f2937; }
        h2 { color: #075E3D; margin-bottom: 4px; }
        p { margin-top: 0; color: #4b5563; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #d1d5db; padding: 6px; text-align: left; vertical-align: top; }
        th { background-color: #E4EEE4; color: #075E3D; }
    </style>
</head>
<body>
    <h2>Laporan Kunjungan &amp; Pemeriksaan UKS - MEDISPACE</h2>
    <p>SMK Wikrama Bogor · Dicetak pada {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Siswa</th>
                <th>Kelas</th>
                <th>Petugas</th>
                <th>Keluhan</th>
                <th>Tindakan</th>
                <th>Obat Diberikan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kunjungans as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->tanggal_kunjungan }} {{ $item->waktu_kunjungan }}</td>
                    <td>{{ $item->siswa->nama_siswa ?? '-' }}</td>
                    <td>{{ $item->siswa->kelas->nama_kelas ?? '-' }}</td>
                    <td>{{ $item->petugas->nama_petugas ?? '-' }}</td>
                    <td>{{ $item->keluhan }}</td>
                    <td>{{ $item->detailPemeriksaan->tindakan ?? '-' }}</td>
                    <td>
                        @forelse ($item->daftarObat as $obat)
                            {{ $obat->nama_obat }} ({{ $obat->pivot->jumlah }} {{ $obat->satuan }})<br>
                        @empty
                            -
                        @endforelse
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

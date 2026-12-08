<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok Obat - MEDISPACE</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #1f2937; }
        h2 { color: #075E3D; margin-bottom: 4px; }
        p { margin-top: 0; color: #4b5563; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #d1d5db; padding: 8px; text-align: left; }
        th { background-color: #E4EEE4; color: #075E3D; }
    </style>
</head>
<body>
    <h2>Laporan Persediaan Obat UKS - MEDISPACE</h2>
    <p>SMK Wikrama Bogor · Dicetak pada {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Obat</th>
                <th>Kategori</th>
                <th>Satuan</th>
                <th>Stok</th>
                <th>Stok Minimum</th>
                <th>Kedaluwarsa</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($obats as $index => $obat)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $obat->nama_obat }}</td>
                    <td>{{ $obat->kategori->nama_kategori ?? '-' }}</td>
                    <td>{{ $obat->satuan }}</td>
                    <td>{{ $obat->stok_obat }}</td>
                    <td>{{ $obat->stok_minimum }}</td>
                    <td>{{ $obat->expired_date }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

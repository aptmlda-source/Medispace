<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function siswaPdf(): Response
    {
        $siswas = Siswa::with(['kelas', 'rayon'])->orderBy('nama_siswa')->get();
        $pdf = Pdf::loadView('exports.siswa_pdf', compact('siswas'));

        return $pdf->download('laporan-data-siswa.pdf');
    }

    public function siswaExcel(): StreamedResponse
    {
        $siswas = Siswa::with(['kelas', 'rayon'])->orderBy('nama_siswa')->get();

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Siswa');

        $headers = ['No', 'NIS', 'Nama Siswa', 'Jenis Kelamin', 'Tanggal Lahir', 'Kelas', 'Rayon'];
        $sheet->fromArray($headers, null, 'A1');

        $row = 2;
        foreach ($siswas as $index => $siswa) {
            $sheet->fromArray([
                $index + 1,
                $siswa->nis,
                $siswa->nama_siswa,
                $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
                $siswa->tanggal_lahir,
                $siswa->kelas->nama_kelas ?? '-',
                $siswa->rayon->nama_rayon ?? '-',
            ], null, 'A'.$row);
            $row++;
        }

        return $this->downloadSpreadsheet($spreadsheet, 'laporan-data-siswa.xlsx');
    }

    public function obatPdf(): Response
    {
        $obats = Obat::with('kategori')->orderBy('nama_obat')->get();
        $pdf = Pdf::loadView('exports.obat_pdf', compact('obats'));

        return $pdf->download('laporan-stok-obat.pdf');
    }

    public function obatExcel(): StreamedResponse
    {
        $obats = Obat::with('kategori')->orderBy('nama_obat')->get();

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Obat');

        $headers = ['No', 'Nama Obat', 'Kategori', 'Satuan', 'Stok', 'Stok Minimum', 'Status Stok', 'Kedaluwarsa'];
        $sheet->fromArray($headers, null, 'A1');

        $row = 2;
        foreach ($obats as $index => $obat) {
            $sheet->fromArray([
                $index + 1,
                $obat->nama_obat,
                $obat->kategori->nama_kategori ?? '-',
                $obat->satuan,
                $obat->stok_obat,
                $obat->stok_minimum,
                $obat->isStokMenipis() ? 'Stok Menipis' : 'Aman',
                $obat->expired_date,
            ], null, 'A'.$row);
            $row++;
        }

        return $this->downloadSpreadsheet($spreadsheet, 'laporan-stok-obat.xlsx');
    }

    public function kunjunganPdf(Request $request): Response
    {
        $kunjungans = $this->filteredKunjungan($request);

        $pdf = Pdf::loadView('exports.kunjungan_pdf', compact('kunjungans'))->setPaper('a4', 'landscape');

        return $pdf->download('laporan-kunjungan-uks.pdf');
    }

    public function kunjunganExcel(Request $request): StreamedResponse
    {
        $kunjungans = $this->filteredKunjungan($request);

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Kunjungan');

        $headers = ['No', 'Tanggal', 'Waktu', 'Siswa', 'Kelas', 'Petugas', 'Keluhan', 'Tindakan', 'Obat Diberikan'];
        $sheet->fromArray($headers, null, 'A1');

        $row = 2;
        foreach ($kunjungans as $index => $kunjungan) {
            $obatList = $kunjungan->daftarObat
                ->map(fn ($obat) => $obat->nama_obat.' ('.$obat->pivot->jumlah.')')
                ->implode(', ');

            $sheet->fromArray([
                $index + 1,
                $kunjungan->tanggal_kunjungan,
                $kunjungan->waktu_kunjungan,
                $kunjungan->siswa->nama_siswa ?? '-',
                $kunjungan->siswa->kelas->nama_kelas ?? '-',
                $kunjungan->petugas->nama_petugas ?? '-',
                $kunjungan->keluhan,
                $kunjungan->detailPemeriksaan->tindakan ?? '-',
                $obatList !== '' ? $obatList : '-',
            ], null, 'A'.$row);
            $row++;
        }

        return $this->downloadSpreadsheet($spreadsheet, 'laporan-kunjungan-uks.xlsx');
    }

    private function filteredKunjungan(Request $request): Collection
    {
        $periode = $request->input('periode', 'semua');
        $rayonId = $request->input('id_rayon');

        return Kunjungan::select(['id_kunjungan', 'id_siswa', 'id_petugas', 'tanggal_kunjungan', 'waktu_kunjungan', 'keluhan'])->with(['siswa.kelas', 'siswa.rayon', 'petugas', 'detailPemeriksaan', 'daftarObat'])
            ->when($periode === 'bulan_ini', fn ($query) => $query->whereMonth('tanggal_kunjungan', now()->month)->whereYear('tanggal_kunjungan', now()->year))
            ->when($periode === '30_hari', fn ($query) => $query->whereDate('tanggal_kunjungan', '>=', now()->subDays(30)->toDateString()))
            ->when($periode === '7_hari', fn ($query) => $query->whereDate('tanggal_kunjungan', '>=', now()->subDays(7)->toDateString()))
            ->when($rayonId, fn ($query) => $query->whereHas('siswa', fn ($siswaQuery) => $siswaQuery->where('id_rayon', $rayonId)))
            ->latest('tanggal_kunjungan')
            ->get();
    }

    private function downloadSpreadsheet(Spreadsheet $spreadsheet, string $filename): StreamedResponse
    {
        return response()->streamDownload(function () use ($spreadsheet): void {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}

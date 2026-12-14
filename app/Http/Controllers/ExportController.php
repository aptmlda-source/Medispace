<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Rayon;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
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

        $columns = [
            ['header' => 'No', 'align' => Alignment::HORIZONTAL_CENTER, 'minWidth' => 6, 'maxWidth' => 8, 'format' => '#,##0'],
            ['header' => 'NIS', 'align' => Alignment::HORIZONTAL_CENTER, 'minWidth' => 14, 'maxWidth' => 18, 'type' => 'string'],
            ['header' => 'Nama Siswa', 'align' => Alignment::HORIZONTAL_LEFT, 'minWidth' => 24, 'maxWidth' => 36, 'wrap' => true],
            ['header' => 'Jenis Kelamin', 'align' => Alignment::HORIZONTAL_CENTER, 'minWidth' => 15, 'maxWidth' => 18],
            ['header' => 'Tanggal Lahir', 'align' => Alignment::HORIZONTAL_CENTER, 'minWidth' => 15, 'maxWidth' => 18],
            ['header' => 'Kelas', 'align' => Alignment::HORIZONTAL_LEFT, 'minWidth' => 14, 'maxWidth' => 24],
            ['header' => 'Rayon', 'align' => Alignment::HORIZONTAL_LEFT, 'minWidth' => 16, 'maxWidth' => 26],
        ];

        $rows = [];
        foreach ($siswas as $index => $siswa) {
            $rows[] = [
                $index + 1,
                (string) $siswa->nis,
                $siswa->nama_siswa,
                $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
                $this->formatDate($siswa->tanggal_lahir),
                $siswa->kelas->nama_kelas ?? '-',
                $siswa->rayon->nama_rayon ?? '-',
            ];
        }

        $spreadsheet = $this->createReportSpreadsheet(
            sheetTitle: 'Data Siswa',
            reportTitle: 'LAPORAN DATA SISWA - MEDISPACE UKS',
            subtitle: 'SMK Wikrama Bogor · Dicetak: '.now()->format('d/m/Y H:i').' WIB · Total Siswa: '.number_format($siswas->count(), 0, ',', '.'),
            columns: $columns,
            rows: $rows,
            landscape: false,
        );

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

        $columns = [
            ['header' => 'No', 'align' => Alignment::HORIZONTAL_CENTER, 'minWidth' => 6, 'maxWidth' => 8, 'format' => '#,##0'],
            ['header' => 'Nama Obat', 'align' => Alignment::HORIZONTAL_LEFT, 'minWidth' => 24, 'maxWidth' => 36, 'wrap' => true],
            ['header' => 'Kategori', 'align' => Alignment::HORIZONTAL_LEFT, 'minWidth' => 16, 'maxWidth' => 24],
            ['header' => 'Satuan', 'align' => Alignment::HORIZONTAL_CENTER, 'minWidth' => 12, 'maxWidth' => 16],
            ['header' => 'Stok', 'align' => Alignment::HORIZONTAL_RIGHT, 'minWidth' => 11, 'maxWidth' => 14, 'format' => '#,##0'],
            ['header' => 'Stok Minimum', 'align' => Alignment::HORIZONTAL_RIGHT, 'minWidth' => 15, 'maxWidth' => 18, 'format' => '#,##0'],
            ['header' => 'Status Stok', 'align' => Alignment::HORIZONTAL_CENTER, 'minWidth' => 15, 'maxWidth' => 18],
            ['header' => 'Kedaluwarsa', 'align' => Alignment::HORIZONTAL_CENTER, 'minWidth' => 15, 'maxWidth' => 18],
        ];

        $rows = [];
        $totalStok = 0;
        $stokMenipis = 0;

        foreach ($obats as $index => $obat) {
            $isMenipis = $obat->isStokMenipis();
            $totalStok += (int) $obat->stok_obat;
            if ($isMenipis) {
                $stokMenipis++;
            }

            $rows[] = [
                $index + 1,
                $obat->nama_obat,
                $obat->kategori->nama_kategori ?? '-',
                $obat->satuan,
                (int) $obat->stok_obat,
                (int) $obat->stok_minimum,
                $isMenipis ? 'Stok Menipis' : 'Aman',
                $this->formatDate($obat->expired_date),
            ];
        }

        $spreadsheet = $this->createReportSpreadsheet(
            sheetTitle: 'Data Obat',
            reportTitle: 'LAPORAN DATA & PERSEDIAAN OBAT UKS - MEDISPACE',
            subtitle: 'SMK Wikrama Bogor · Dicetak: '.now()->format('d/m/Y H:i').' WIB · Jenis Obat: '.number_format($obats->count(), 0, ',', '.').' · Total Stok: '.number_format($totalStok, 0, ',', '.').' · Stok Menipis: '.number_format($stokMenipis, 0, ',', '.'),
            columns: $columns,
            rows: $rows,
            landscape: true,
        );

        $sheet = $spreadsheet->getActiveSheet();
        $firstDataRow = 5;
        $rowCount = count($rows);

        if ($rowCount > 0) {
            $lastDataRow = $firstDataRow + $rowCount - 1;

            for ($r = $firstDataRow; $r <= $lastDataRow; $r++) {
                $statusValue = $sheet->getCell('G'.$r)->getValue();
                $isMenipis = $statusValue === 'Stok Menipis';
                $sheet->getStyle('G'.$r)->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => $isMenipis ? '92400E' : '075E3D'],
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => $isMenipis ? 'FEF3C7' : 'E4EEE4'],
                    ],
                ]);
            }

            // Baris total persediaan obat
            $summaryRow = $lastDataRow + 1;
            $sheet->mergeCells("A{$summaryRow}:D{$summaryRow}");
            $sheet->setCellValue("A{$summaryRow}", 'Total Keseluruhan');
            $sheet->setCellValue("E{$summaryRow}", "=SUM(E{$firstDataRow}:E{$lastDataRow})");
            $sheet->setCellValue("F{$summaryRow}", "=SUM(F{$firstDataRow}:F{$lastDataRow})");
            $sheet->mergeCells("G{$summaryRow}:H{$summaryRow}");
            $sheet->setCellValue("G{$summaryRow}", number_format($obats->count(), 0, ',', '.').' jenis obat');

            $sheet->getStyle("A{$summaryRow}:H{$summaryRow}")->applyFromArray([
                'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '075E3D']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E4EEE4']],
                'borders' => [
                    'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '94A3B8']],
                    'top' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => '075E3D']],
                    'bottom' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => '075E3D']],
                ],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheet->getStyle("A{$summaryRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("E{$summaryRow}:F{$summaryRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("E{$summaryRow}:F{$summaryRow}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("G{$summaryRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getRowDimension($summaryRow)->setRowHeight(22);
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

        $columns = [
            ['header' => 'No', 'align' => Alignment::HORIZONTAL_CENTER, 'minWidth' => 6, 'maxWidth' => 8, 'format' => '#,##0'],
            ['header' => 'Tanggal', 'align' => Alignment::HORIZONTAL_CENTER, 'minWidth' => 13, 'maxWidth' => 15],
            ['header' => 'Waktu', 'align' => Alignment::HORIZONTAL_CENTER, 'minWidth' => 12, 'maxWidth' => 14],
            ['header' => 'Siswa', 'align' => Alignment::HORIZONTAL_LEFT, 'minWidth' => 22, 'maxWidth' => 30, 'wrap' => true],
            ['header' => 'Kelas', 'align' => Alignment::HORIZONTAL_LEFT, 'minWidth' => 14, 'maxWidth' => 20],
            ['header' => 'Petugas', 'align' => Alignment::HORIZONTAL_LEFT, 'minWidth' => 18, 'maxWidth' => 26],
            ['header' => 'Keluhan', 'align' => Alignment::HORIZONTAL_LEFT, 'minWidth' => 28, 'maxWidth' => 42, 'wrap' => true],
            ['header' => 'Tindakan', 'align' => Alignment::HORIZONTAL_LEFT, 'minWidth' => 28, 'maxWidth' => 42, 'wrap' => true],
            ['header' => 'Obat Diberikan', 'align' => Alignment::HORIZONTAL_LEFT, 'minWidth' => 26, 'maxWidth' => 38, 'wrap' => true],
        ];

        $rows = [];
        foreach ($kunjungans as $index => $kunjungan) {
            $obatList = $kunjungan->daftarObat
                ->map(fn ($obat) => $obat->nama_obat.' ('.number_format((int) $obat->pivot->jumlah, 0, ',', '.').' '.$obat->satuan.')')
                ->implode(', ');

            $rows[] = [
                $index + 1,
                $this->formatDate($kunjungan->tanggal_kunjungan),
                $this->formatTime($kunjungan->waktu_kunjungan),
                $kunjungan->siswa->nama_siswa ?? '-',
                $kunjungan->siswa->kelas->nama_kelas ?? '-',
                $kunjungan->petugas->nama_petugas ?? 'Belum ditangani',
                $kunjungan->keluhan,
                $kunjungan->detailPemeriksaan->tindakan ?? '-',
                $obatList !== '' ? $obatList : '-',
            ];
        }

        $periodeLabel = match ($request->input('periode', 'semua')) {
            'bulan_ini' => 'Bulan Ini',
            '30_hari' => '30 Hari Terakhir',
            '7_hari' => '7 Hari Terakhir',
            default => 'Semua Waktu',
        };
        $rayonName = $request->filled('id_rayon')
            ? (Rayon::find($request->input('id_rayon'))?->nama_rayon ?? 'Semua Rayon')
            : 'Semua Rayon';

        $spreadsheet = $this->createReportSpreadsheet(
            sheetTitle: 'Data Kunjungan',
            reportTitle: 'LAPORAN KUNJUNGAN & PEMERIKSAAN UKS - MEDISPACE',
            subtitle: 'SMK Wikrama Bogor · Periode: '.$periodeLabel.' · Rayon: '.$rayonName.' · Dicetak: '.now()->format('d/m/Y H:i').' WIB · Total Kunjungan: '.number_format($kunjungans->count(), 0, ',', '.'),
            columns: $columns,
            rows: $rows,
            landscape: true,
        );

        return $this->downloadSpreadsheet($spreadsheet, 'laporan-kunjungan-uks.xlsx');
    }

    private function filteredKunjungan(Request $request): Collection
    {
        $periode = $request->input('periode', 'semua');
        $rayonId = $request->input('id_rayon');

        return Kunjungan::select(['id_kunjungan', 'id_siswa', 'id_petugas', 'tanggal_kunjungan', 'waktu_kunjungan', 'keluhan'])
            ->with(['siswa.kelas', 'siswa.rayon', 'petugas', 'detailPemeriksaan', 'daftarObat'])
            ->when($periode === 'bulan_ini', fn ($query) => $query->whereMonth('tanggal_kunjungan', now()->month)->whereYear('tanggal_kunjungan', now()->year))
            ->when($periode === '30_hari', fn ($query) => $query->whereDate('tanggal_kunjungan', '>=', now()->subDays(30)->toDateString()))
            ->when($periode === '7_hari', fn ($query) => $query->whereDate('tanggal_kunjungan', '>=', now()->subDays(7)->toDateString()))
            ->when($rayonId, fn ($query) => $query->whereHas('siswa', fn ($siswaQuery) => $siswaQuery->where('id_rayon', $rayonId)))
            ->latest('tanggal_kunjungan')
            ->orderByDesc('waktu_kunjungan')
            ->orderByDesc('id_kunjungan')
            ->get();
    }

    /**
     * @param  array<int, array{header: string, align?: string, minWidth?: int, maxWidth?: int, format?: string, type?: string, wrap?: bool}>  $columns
     * @param  array<int, array<int, mixed>>  $rows
     */
    private function createReportSpreadsheet(
        string $sheetTitle,
        string $reportTitle,
        string $subtitle,
        array $columns,
        array $rows,
        bool $landscape = true,
    ): Spreadsheet {
        $spreadsheet = new Spreadsheet;
        $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(10);

        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle($sheetTitle);

        $columnCount = count($columns);
        $lastCol = Coordinate::stringFromColumnIndex($columnCount);

        // Judul & informasi laporan
        $sheet->mergeCells("A1:{$lastCol}1");
        $sheet->setCellValue('A1', $reportTitle);
        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => '075E3D']],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_LEFT,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(28);

        $sheet->mergeCells("A2:{$lastCol}2");
        $sheet->setCellValue('A2', $subtitle);
        $sheet->getStyle('A2')->applyFromArray([
            'font' => ['size' => 10, 'color' => ['rgb' => '5B6B62']],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_LEFT,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);
        $sheet->getRowDimension(2)->setRowHeight(20);
        $sheet->getRowDimension(3)->setRowHeight(8);

        // Header tabel
        $headerRow = 4;
        $columnWidths = [];
        foreach ($columns as $colIdx => $colConfig) {
            $colLetter = Coordinate::stringFromColumnIndex($colIdx + 1);
            $sheet->setCellValue($colLetter.$headerRow, $colConfig['header']);
            $columnWidths[$colIdx] = max(mb_strlen($colConfig['header']), $colConfig['minWidth'] ?? 10);
        }

        $sheet->getStyle("A{$headerRow}:{$lastCol}{$headerRow}")->applyFromArray([
            'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '075E3D']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E4EEE4']],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '94A3B8']],
                'top' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => '075E3D']],
                'bottom' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => '075E3D']],
            ],
        ]);
        $sheet->getRowDimension($headerRow)->setRowHeight(24);

        foreach ($columns as $colIdx => $colConfig) {
            $colLetter = Coordinate::stringFromColumnIndex($colIdx + 1);
            $sheet->getStyle($colLetter.$headerRow)->getAlignment()->setHorizontal($colConfig['align'] ?? Alignment::HORIZONTAL_LEFT);
        }

        // Isi data
        $firstDataRow = $headerRow + 1;
        if (count($rows) === 0) {
            $sheet->mergeCells("A{$firstDataRow}:{$lastCol}{$firstDataRow}");
            $sheet->setCellValue("A{$firstDataRow}", 'Belum ada data untuk ditampilkan.');
            $sheet->getStyle("A{$firstDataRow}:{$lastCol}{$firstDataRow}")->applyFromArray([
                'font' => ['italic' => true, 'color' => ['rgb' => '5B6B62']],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'borders' => [
                    'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']],
                ],
            ]);
            $sheet->getRowDimension($firstDataRow)->setRowHeight(24);
            $lastDataRow = $firstDataRow;
        } else {
            foreach ($rows as $rowOffset => $rowValues) {
                $rowNum = $firstDataRow + $rowOffset;

                foreach ($rowValues as $colIdx => $value) {
                    $colLetter = Coordinate::stringFromColumnIndex($colIdx + 1);
                    $colConfig = $columns[$colIdx];

                    if (($colConfig['type'] ?? null) === 'string') {
                        $sheet->setCellValueExplicit($colLetter.$rowNum, (string) $value, DataType::TYPE_STRING);
                    } else {
                        $sheet->setCellValue($colLetter.$rowNum, $value);
                    }

                    if (! empty($colConfig['format'])) {
                        $sheet->getStyle($colLetter.$rowNum)->getNumberFormat()->setFormatCode($colConfig['format']);
                    }

                    $textLength = mb_strlen((string) $value);
                    $columnWidths[$colIdx] = max($columnWidths[$colIdx], $textLength);
                }

                $fillColor = $rowOffset % 2 === 1 ? 'F7F9F5' : 'FFFFFF';
                $sheet->getStyle("A{$rowNum}:{$lastCol}{$rowNum}")->applyFromArray([
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $fillColor]],
                    'borders' => [
                        'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']],
                    ],
                ]);
                $sheet->getRowDimension($rowNum)->setRowHeight(-1);
            }

            $lastDataRow = $firstDataRow + count($rows) - 1;

            // Alignment per kolom dan outline border
            foreach ($columns as $colIdx => $colConfig) {
                $colLetter = Coordinate::stringFromColumnIndex($colIdx + 1);
                $range = "{$colLetter}{$firstDataRow}:{$colLetter}{$lastDataRow}";
                $alignment = $sheet->getStyle($range)->getAlignment();
                $alignment->setHorizontal($colConfig['align'] ?? Alignment::HORIZONTAL_LEFT);
                $alignment->setVertical(! empty($colConfig['wrap']) ? Alignment::VERTICAL_TOP : Alignment::VERTICAL_CENTER);
                if (! empty($colConfig['wrap'])) {
                    $alignment->setWrapText(true);
                }
            }
        }

        $sheet->getStyle("A{$headerRow}:{$lastCol}{$lastDataRow}")->applyFromArray([
            'borders' => [
                'outline' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => '075E3D']],
            ],
        ]);

        // Atur lebar kolom agar isi tidak terpotong
        $this->applyColumnWidths($sheet, $columns, $columnWidths);

        $sheet->freezePane('A'.$firstDataRow);
        $sheet->getPageSetup()
            ->setOrientation($landscape ? PageSetup::ORIENTATION_LANDSCAPE : PageSetup::ORIENTATION_PORTRAIT)
            ->setPaperSize(PageSetup::PAPERSIZE_A4)
            ->setFitToWidth(1)
            ->setFitToHeight(0);
        $sheet->setShowGridlines(true);

        return $spreadsheet;
    }

    /**
     * @param  array<int, array{minWidth?: int, maxWidth?: int}>  $columns
     * @param  array<int, int>  $measuredWidths
     */
    private function applyColumnWidths(Worksheet $sheet, array $columns, array $measuredWidths): void
    {
        foreach ($columns as $colIdx => $colConfig) {
            $colLetter = Coordinate::stringFromColumnIndex($colIdx + 1);
            $minWidth = $colConfig['minWidth'] ?? 10;
            $maxWidth = $colConfig['maxWidth'] ?? 40;
            $computedWidth = min($maxWidth, max($minWidth, $measuredWidths[$colIdx] + 4));
            $sheet->getColumnDimension($colLetter)->setWidth($computedWidth);
        }
    }

    private function formatDate(?string $date): string
    {
        if (empty($date)) {
            return '-';
        }

        return Carbon::parse($date)->format('d/m/Y');
    }

    private function formatTime(?string $time): string
    {
        if (empty($time)) {
            return '-';
        }

        return Str::substr($time, 0, 5).' WIB';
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

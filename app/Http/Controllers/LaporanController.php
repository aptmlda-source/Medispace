<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\ObatDiberikan;
use App\Models\ObatMasuk;
use App\Models\Rayon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $tab = in_array($request->input('tab'), ['kunjungan', 'obat', 'pemberian'], true)
            ? $request->input('tab')
            : 'kunjungan';
        $periode = in_array($request->input('periode'), ['semua', 'bulan_ini', '30_hari', '7_hari'], true)
            ? $request->input('periode')
            : 'semua';
        $rayonId = $request->input('id_rayon');

        $rayons = Rayon::withCount('siswa')->orderBy('nama_rayon')->get();

        // Filter kunjungan sesuai periode dan rayon
        $kunjunganQuery = Kunjungan::select(['id_kunjungan', 'id_siswa', 'tanggal_kunjungan'])->with(['siswa.kelas', 'siswa.rayon', 'daftarObat'])
            ->when($periode === 'bulan_ini', fn ($query) => $query->whereMonth('tanggal_kunjungan', now()->month)->whereYear('tanggal_kunjungan', now()->year))
            ->when($periode === '30_hari', fn ($query) => $query->whereDate('tanggal_kunjungan', '>=', now()->subDays(30)->toDateString()))
            ->when($periode === '7_hari', fn ($query) => $query->whereDate('tanggal_kunjungan', '>=', now()->subDays(7)->toDateString()))
            ->when($rayonId, fn ($query) => $query->whereHas('siswa', fn ($siswaQuery) => $siswaQuery->where('id_rayon', $rayonId)));

        $kunjungans = $kunjunganQuery->get();
        $totalKunjungan = $kunjungans->count();
        $siswaTerlayani = $kunjungans->pluck('id_siswa')->unique()->count();

        $kunjunganIds = $kunjungans->pluck('id_kunjungan');
        $obatDiberikanQuery = ObatDiberikan::with(['kunjungan' => fn ($query) => $query->select(['id_kunjungan', 'id_siswa', 'id_petugas', 'tanggal_kunjungan', 'waktu_kunjungan', 'keluhan']), 'kunjungan.siswa.kelas', 'kunjungan.siswa.rayon', 'obat'])
            ->whereIn('id_kunjungan', $kunjunganIds);
        $daftarPemberian = $obatDiberikanQuery->orderByDesc('id_obat_diberikan')->get();
        $unitObatDiberikan = $daftarPemberian->sum('jumlah');
        $jumlahTransaksiObat = $daftarPemberian->count();
        $kunjunganDenganObat = $daftarPemberian->pluck('id_kunjungan')->unique()->count();

        $periodeBulanLabel = now()->startOfMonth()->format('d').'–'.now()->endOfMonth()->locale('id')->translatedFormat('d F Y');
        $periodeGrowthLabel = 'Seluruh kunjungan tercatat';

        if ($periode !== 'semua') {
            $prevQuery = Kunjungan::query()
                ->when($rayonId, fn ($query) => $query->whereHas('siswa', fn ($siswaQuery) => $siswaQuery->where('id_rayon', $rayonId)));

            if ($periode === 'bulan_ini') {
                $prevMonth = now()->subMonth();
                $prevQuery->whereMonth('tanggal_kunjungan', $prevMonth->month)
                    ->whereYear('tanggal_kunjungan', $prevMonth->year);
                $prevLabel = $prevMonth->locale('id')->translatedFormat('F');
            } elseif ($periode === '30_hari') {
                $prevQuery->whereDate('tanggal_kunjungan', '>=', now()->subDays(60)->toDateString())
                    ->whereDate('tanggal_kunjungan', '<', now()->subDays(30)->toDateString());
                $prevLabel = 'periode lalu';
            } else {
                $prevQuery->whereDate('tanggal_kunjungan', '>=', now()->subDays(14)->toDateString())
                    ->whereDate('tanggal_kunjungan', '<', now()->subDays(7)->toDateString());
                $prevLabel = 'periode lalu';
            }

            $prevCount = $prevQuery->count();
            if ($prevCount > 0) {
                $diffPct = (int) round((($totalKunjungan - $prevCount) / $prevCount) * 100);
                $periodeGrowthLabel = match (true) {
                    $diffPct > 0 => "↑ {$diffPct}% dari {$prevLabel}",
                    $diffPct < 0 => '↓ '.abs($diffPct)."% dari {$prevLabel}",
                    default => "Sama dengan {$prevLabel}",
                };
            } else {
                $periodeGrowthLabel = $periode === 'bulan_ini'
                    ? 'Bulan '.now()->locale('id')->translatedFormat('F Y')
                    : 'Pada periode terpilih';
            }
        }

        // Rekap per rayon untuk tabel utama tab Kunjungan UKS
        $totalRayonCount = $rayons->count();
        $rekapRayon = $rayons
            ->when($rayonId, fn ($col) => $col->where('id_rayon', (int) $rayonId))
            ->map(function (Rayon $rayon) use ($kunjungans): array {
                $kunjunganRayon = $kunjungans->filter(
                    fn (Kunjungan $kunjungan) => $kunjungan->siswa?->id_rayon === $rayon->id_rayon
                );

                return [
                    'nama_rayon' => $rayon->nama_rayon,
                    'jumlah_siswa' => $rayon->siswa_count,
                    'total' => $kunjunganRayon->count(),
                ];
            })
            ->values();

        // Data untuk tab Persediaan Obat
        $obats = Obat::with('kategori')->orderBy('nama_obat')->get();
        $totalStokObat = $obats->sum('stok_obat');
        $obatMenipisCount = $obats->filter->isStokMenipis()->count();
        $obatMasukCount = ObatMasuk::sum('jumlah');
        $totalJenisObat = $obats->count();

        return view('laporan.index', compact(
            'tab',
            'periode',
            'rayonId',
            'rayons',
            'totalKunjungan',
            'siswaTerlayani',
            'unitObatDiberikan',
            'jumlahTransaksiObat',
            'kunjunganDenganObat',
            'periodeBulanLabel',
            'periodeGrowthLabel',
            'daftarPemberian',
            'rekapRayon',
            'totalRayonCount',
            'obats',
            'totalStokObat',
            'obatMenipisCount',
            'obatMasukCount',
            'totalJenisObat'
        ));
    }
}

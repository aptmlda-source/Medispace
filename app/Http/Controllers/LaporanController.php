<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\LaporanKunjungan;
use App\Models\Obat;
use App\Models\ObatDiberikan;
use App\Models\ObatMasuk;
use App\Models\Rayon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        // ngambil pilihan tab dan periode dari URL. kalo ga sesuai, pakai nilai awal
        $tab = $request->input('tab', 'kunjungan');
        if (! in_array($tab, ['kunjungan', 'obat', 'pemberian'], true)) {
            $tab = 'kunjungan';
        }

        $periode = $request->input('periode', 'semua');
        if (! in_array($periode, ['semua', 'bulan_ini', '30_hari', '7_hari'], true)) {
            $periode = 'semua';
        }

        $rayonId = $request->input('id_rayon');

        // ngambil daftar rayon buat pilihan filter dan tabel rekap.
        $rayons = Rayon::withCount('siswa')->orderBy('nama_rayon')->get();

        // Siapkan data kunjungan, lalu tambahkan filter sesuai pilihan pengguna.
        $kunjunganQuery = Kunjungan::select([
            'id_kunjungan',
            'id_siswa',
            'tanggal_kunjungan',
        ])->with(['siswa.kelas', 'siswa.rayon', 'daftarObat']);

        if ($periode === 'bulan_ini') {
            $kunjunganQuery->whereMonth('tanggal_kunjungan', now()->month)
                ->whereYear('tanggal_kunjungan', now()->year);
        } elseif ($periode === '30_hari') {
            $kunjunganQuery->whereDate('tanggal_kunjungan', '>=', now()->subDays(30)->toDateString());
        } elseif ($periode === '7_hari') {
            $kunjunganQuery->whereDate('tanggal_kunjungan', '>=', now()->subDays(7)->toDateString());
        }

        if ($rayonId) {
            $kunjunganQuery->whereHas('siswa', function ($query) use ($rayonId) {
                $query->where('id_rayon', $rayonId);
            });
        }

        $kunjungans = $kunjunganQuery->get();

        // Hitung jumlah kunjungan dan jumlah siswa yang pernah dilayani.
        $totalKunjungan = $kunjungans->count();
        $daftarIdSiswa = [];
        $daftarIdKunjungan = [];

        foreach ($kunjungans as $kunjungan) {
            $daftarIdSiswa[] = $kunjungan->id_siswa;
            $daftarIdKunjungan[] = $kunjungan->id_kunjungan;
        }

        $siswaTerlayani = count(array_unique($daftarIdSiswa));

        // Simpan snapshot rekap kunjungan untuk rentang periode yang dipilih.
        $tanggalSelesai = now()->toDateString();
        if ($periode === 'bulan_ini') {
            $tanggalMulai = now()->startOfMonth()->toDateString();
        } elseif ($periode === '30_hari') {
            $tanggalMulai = now()->subDays(30)->toDateString();
        } elseif ($periode === '7_hari') {
            $tanggalMulai = now()->subDays(7)->toDateString();
        } else {
            $tanggalMulai = Kunjungan::min('tanggal_kunjungan') ?? $tanggalSelesai;
        }

        $kunjunganPeriode = Kunjungan::whereDate('tanggal_kunjungan', '>=', $tanggalMulai)
            ->whereDate('tanggal_kunjungan', '<=', $tanggalSelesai)
            ->get(['id_siswa', 'status_obat']);
        $laporanKunjungan = LaporanKunjungan::updateOrCreate(
            [
                'id_petugas' => Auth::user()?->petugas?->id_petugas,
                'periode_mulai' => $tanggalMulai,
                'periode_selesai' => $tanggalSelesai,
            ],
            [
                'total_kunjungan' => $kunjunganPeriode->count(),
                'total_siswa_terlayani' => $kunjunganPeriode->pluck('id_siswa')->unique()->count(),
                'total_diberi_obat' => $kunjunganPeriode->where('status_obat', 'diberi')->count(),
                'total_tidak_diberi_obat' => $kunjunganPeriode->where('status_obat', 'tidak_diberi')->count(),
            ]
        );

        if (! $rayonId) {
            $totalKunjungan = $laporanKunjungan->total_kunjungan;
            $siswaTerlayani = $laporanKunjungan->total_siswa_terlayani;
        }

        // Ambil daftar obat yang diberikan pada kunjungan di atas.
        $daftarPemberian = ObatDiberikan::with([
            'kunjungan' => function ($query) {
                $query->select([
                    'id_kunjungan',
                    'id_siswa',
                    'id_petugas',
                    'tanggal_kunjungan',
                    'waktu_kunjungan',
                    'keluhan',
                ]);
            },
            'kunjungan.siswa.kelas',
            'kunjungan.siswa.rayon',
            'obat',
        ])
            ->whereIn('id_kunjungan', $daftarIdKunjungan)
            ->orderByDesc('id_obat_diberikan')
            ->get();

        $unitObatDiberikan = 0;
        $daftarIdKunjunganDenganObat = [];

        foreach ($daftarPemberian as $pemberian) {
            $unitObatDiberikan += $pemberian->jumlah;
            $daftarIdKunjunganDenganObat[] = $pemberian->id_kunjungan;
        }

        $jumlahTransaksiObat = $daftarPemberian->count();
        $kunjunganDenganObat = count(array_unique($daftarIdKunjunganDenganObat));

        // Siapkan teks periode yang ditampilkan pada laporan.
        $periodeBulanLabel = now()->startOfMonth()->format('d').'–'.now()->endOfMonth()->locale('id')->translatedFormat('d F Y');
        $periodeGrowthLabel = 'Seluruh kunjungan tercatat';

        // Bandingkan jumlah kunjungan dengan periode sebelumnya.
        if ($periode !== 'semua') {
            $prevQuery = Kunjungan::query();

            if ($rayonId) {
                $prevQuery->whereHas('siswa', function ($query) use ($rayonId) {
                    $query->where('id_rayon', $rayonId);
                });
            }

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

            $jumlahPeriodeSebelumnya = $prevQuery->count();

            if ($jumlahPeriodeSebelumnya > 0) {
                $selisihPersen = (int) round((($totalKunjungan - $jumlahPeriodeSebelumnya) / $jumlahPeriodeSebelumnya) * 100);

                if ($selisihPersen > 0) {
                    $periodeGrowthLabel = "Naik {$selisihPersen}% dari {$prevLabel}";
                } elseif ($selisihPersen < 0) {
                    $periodeGrowthLabel = 'Turun '.abs($selisihPersen)."% dari {$prevLabel}";
                } else {
                    $periodeGrowthLabel = "Sama dengan {$prevLabel}";
                }
            } elseif ($periode === 'bulan_ini') {
                $periodeGrowthLabel = 'Bulan '.now()->locale('id')->translatedFormat('F Y');
            } else {
                $periodeGrowthLabel = 'Pada periode terpilih';
            }
        }

        // Buat rekap jumlah kunjungan untuk setiap rayon.
        $rekapRayon = [];
        $totalRayonCount = $rayons->count();

        foreach ($rayons as $rayon) {
            if ($rayonId && $rayon->id_rayon != $rayonId) {
                continue;
            }

            $jumlahKunjunganRayon = 0;

            foreach ($kunjungans as $kunjungan) {
                if ($kunjungan->siswa && $kunjungan->siswa->id_rayon == $rayon->id_rayon) {
                    $jumlahKunjunganRayon++;
                }
            }

            $rekapRayon[] = [
                'nama_rayon' => $rayon->nama_rayon,
                'jumlah_siswa' => $rayon->siswa_count,
                'total' => $jumlahKunjunganRayon,
            ];
        }

        // Hitung ringkasan persediaan obat.
        $obats = Obat::with('kategori')->orderBy('nama_obat')->get();
        $totalStokObat = 0;
        $obatMenipisCount = 0;

        foreach ($obats as $obat) {
            $totalStokObat += $obat->stok_obat;

            if ($obat->isStokMenipis()) {
                $obatMenipisCount++;
            }
        }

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

<?php

namespace Tests\Feature;

use App\Models\KategoriObat;
use App\Models\Kelas;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\ObatMasuk;
use App\Models\Petugas;
use App\Models\Rayon;
use App\Models\Siswa;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Illuminate\Testing\TestResponse;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Tests\TestCase;

class MedispaceWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_and_siswa_cannot_access_petugas_routes(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('siswa.index'))->assertRedirect(route('login'));

        $siswaUser = User::factory()->create(['role' => 'siswa']);
        $this->actingAs($siswaUser);

        $this->get(route('dashboard'))->assertOk()->assertSee('Akun Siswa');
        $this->get(route('siswa.index'))->assertForbidden();
        $this->get(route('petugas.index'))->assertForbidden();
        $this->get(route('kunjungan.index'))->assertForbidden();
        $this->get(route('obat.index'))->assertForbidden();
    }

    public function test_admin_can_crud_master_data_with_search_and_sort(): void
    {
        $this->seed(DatabaseSeeder::class);
        $adminUser = User::where('username', 'admin')->firstOrFail();

        $this->actingAs($adminUser);

        // Petugas tidak boleh kelola data master (hanya admin)
        $petugasUser = User::where('username', 'petugas')->firstOrFail();
        $this->actingAs($petugasUser)->get(route('petugas.index'))->assertForbidden();
        $this->actingAs($petugasUser)->get(route('siswa.index'))->assertForbidden();

        // Admin bisa tambah rayon, kelas, dan siswa
        $this->actingAs($adminUser);
        $this->post(route('rayon.store'), ['nama_rayon' => 'Sukasari 1'])->assertRedirect(route('rayon.index'));
        $rayon = Rayon::where('nama_rayon', 'Sukasari 1')->firstOrFail();

        $this->post(route('kelas.store'), [
            'nama_kelas' => 'XI PPLG 2',
        ])->assertRedirect(route('kelas.index'));
        $kelas = Kelas::where('nama_kelas', 'XI PPLG 2')->firstOrFail();

        $this->post(route('siswa.store'), [
            'nis' => '12309999',
            'nama_siswa' => 'Zaki Ramadhan',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '2009-07-07',
            'id_kelas' => $kelas->id_kelas,
            'id_rayon' => $rayon->id_rayon,
        ])->assertRedirect(route('siswa.index'));

        $this->assertDatabaseHas('siswa', [
            'nis' => '12309999',
            'id_kelas' => $kelas->id_kelas,
            'id_rayon' => $rayon->id_rayon,
        ]);

        $this->get(route('siswa.index', ['search' => 'Zaki', 'sort' => 'nis', 'direction' => 'asc']))
            ->assertOk()
            ->assertSee('Zaki Ramadhan')
            ->assertDontSee('Alya Putri');
    }

    public function test_admin_can_create_petugas_synced_with_user(): void
    {
        $this->seed(DatabaseSeeder::class);
        $adminUser = User::where('username', 'admin')->firstOrFail();

        $this->actingAs($adminUser)
            ->post(route('petugas.store'), [
                'nama_petugas' => 'Suster Rina',
                'username' => 'rina_uks',
                'email' => 'rina@medispace.test',
                'password' => 'password123',
                'role' => 'petugas',
            ])
            ->assertRedirect(route('petugas.index'));

        $user = User::where('username', 'rina_uks')->firstOrFail();
        $petugas = Petugas::where('user_id', $user->id)->firstOrFail();

        $this->assertSame($user->id, $petugas->user_id);
        $this->assertSame('Suster Rina', $petugas->nama_petugas);
        $this->assertSame('petugas', $user->role);
    }

    public function test_siswa_can_submit_own_kunjungan_and_petugas_cannot_manually_create_kunjungan(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertFalse(Route::has('kunjungan.create'));
        $this->assertFalse(Route::has('kunjungan.store'));
        $this->assertFalse(Route::has('obat_masuk.index'));
        $this->assertFalse(Route::has('obat_masuk.create'));
        $this->assertFalse(Route::has('obat_diberikan.index'));
        $this->assertFalse(Route::has('obat_diberikan.create'));
        $this->assertFalse(Route::has('obat_diberikan.edit'));

        $siswaUser = User::where('username', 'siswa')->firstOrFail();
        $siswa = Siswa::where('user_id', $siswaUser->id)->firstOrFail();

        // Siswa dapat melihat halaman daftar kunjungan dan mengirim kunjungan sendiri
        $this->actingAs($siswaUser)
            ->get(route('ruang_siswa.riwayat'))
            ->assertOk()
            ->assertSee('Daftar Kunjungan UKS')
            ->assertSee('Input Kunjungan Baru');

        $this->actingAs($siswaUser)
            ->post(route('ruang_siswa.kunjungan.store'), [
                'tanggal_kunjungan' => now()->toDateString(),
                'waktu_kunjungan' => '10:15',
                'keluhan' => 'Demam dan pusing setelah olahraga',
            ])
            ->assertRedirect(route('ruang_siswa.riwayat'))
            ->assertSessionHas('success');

        $kunjungan = Kunjungan::latest('id_kunjungan')->firstOrFail();
        $this->assertSame($siswa->id_siswa, $kunjungan->id_siswa);
        $this->assertNull($kunjungan->id_petugas);
        $this->assertSame('Demam dan pusing setelah olahraga', $kunjungan->keluhan);

        // Siswa tanpa data master siswa tertolak dengan pesan validasi
        $unlinkedSiswaUser = User::factory()->create(['role' => 'siswa', 'name' => 'Tanpa Data Siswa', 'username' => 'tanpa_siswa']);
        $this->actingAs($unlinkedSiswaUser)
            ->from(route('ruang_siswa.riwayat'))
            ->post(route('ruang_siswa.kunjungan.store'), [
                'tanggal_kunjungan' => now()->toDateString(),
                'waktu_kunjungan' => '10:20',
                'keluhan' => 'Sakit perut',
            ])
            ->assertSessionHasErrors('siswa');

        // Petugas tidak dapat mengakses input kunjungan manual / halaman obat_diberikan & obat_masuk terpisah
        $petugasUser = User::where('username', 'petugas')->firstOrFail();
        $this->actingAs($petugasUser)->get('/kunjungan/create')->assertNotFound();
        $this->actingAs($petugasUser)->post('/kunjungan', [])->assertStatus(405);
        $this->actingAs($petugasUser)->get('/obat_masuk')->assertStatus(405);
        $this->actingAs($petugasUser)->get('/obat_diberikan')->assertStatus(405);

        // Petugas dapat melihat kunjungan siswa dan menyimpan pemeriksaan (otomatis mengisi id_petugas)
        $this->actingAs($petugasUser)
            ->get(route('kunjungan.index'))
            ->assertOk()
            ->assertSee('Demam dan pusing setelah olahraga')
            ->assertDontSee('Catat Kunjungan');

        $this->actingAs($petugasUser)
            ->post(route('detail_pemeriksaan.store'), [
                'id_kunjungan' => $kunjungan->id_kunjungan,
                'suhu_tubuh' => 37.9,
                'tekanan_darah' => '110/70',
                'kondisi_siswa' => 'Demam ringan',
                'tindakan' => 'Istirahat dan kompres hangat',
                'redirect_to' => 'kunjungan',
            ])
            ->assertRedirect(route('kunjungan.show', $kunjungan->id_kunjungan));

        $this->assertSame($petugasUser->petugas->id_petugas, $kunjungan->fresh()->id_petugas);
    }

    public function test_merged_obat_and_obat_masuk_plus_pemeriksaan_obat_diberikan(): void
    {
        $this->seed(DatabaseSeeder::class);
        $petugasUser = User::where('username', 'petugas')->firstOrFail();
        $siswaUser = User::where('username', 'siswa')->firstOrFail();
        $kategori = KategoriObat::firstOrFail();

        $this->actingAs($petugasUser);

        // Halaman obat menampilkan satu tabel terpadu data obat & riwayat obat masuk + tombol + Obat Masuk
        $obatIndexResponse = $this->get(route('obat.index'))
            ->assertOk()
            ->assertSee('Data Obat & Stok')
            ->assertSee('+ Obat Masuk')
            ->assertSee('Catat Obat Masuk')
            ->assertSee('Riwayat Obat Masuk')
            ->assertDontSee('Obat Diberikan</a>');

        $this->assertSame(1, substr_count($obatIndexResponse->getContent(), '<table'));

        // Tambah obat baru stok 10
        $this->post(route('obat.store'), [
            'nama_obat' => 'Antimo',
            'id_kategori' => $kategori->id_kategori,
            'satuan' => 'Tablet',
            'stok_obat' => 10,
            'stok_minimum' => 5,
            'expired_date' => '2028-01-01',
            'deskripsi' => 'Obat mual',
        ])->assertRedirect(route('obat.index'));

        $obat = Obat::where('nama_obat', 'Antimo')->firstOrFail();

        // Obat masuk +5 -> stok otomatis jadi 15 & redirect ke obat.index
        $this->post(route('obat_masuk.store'), [
            'id_obat' => $obat->id_obat,
            'tanggal_masuk' => now()->toDateString(),
            'jumlah' => 5,
            'sumber_obat' => 'Dana BOS',
            'deskripsi' => 'Tambahan stok',
        ])->assertRedirect(route('obat.index'));

        // Obat masuk kedua dan ketiga untuk obat yang sama -> tetap tampil rapi di satu tabel terpadu
        $this->post(route('obat_masuk.store'), [
            'id_obat' => $obat->id_obat,
            'tanggal_masuk' => now()->toDateString(),
            'jumlah' => 3,
            'sumber_obat' => 'Pengadaan Komite',
        ])->assertRedirect(route('obat.index'));

        $this->post(route('obat_masuk.store'), [
            'id_obat' => $obat->id_obat,
            'tanggal_masuk' => now()->toDateString(),
            'jumlah' => 2,
            'sumber_obat' => 'Bantuan Puskesmas',
        ])->assertRedirect(route('obat.index'));

        $this->assertSame(20, $obat->fresh()->stok_obat);

        $filteredObatHtml = $this->get(route('obat.index', [
            'search' => 'Dana BOS',
            'id_kategori' => $kategori->id_kategori,
            'status_stok' => 'aman',
        ]))
            ->assertOk()
            ->assertSee('Antimo')
            ->assertSee('Dana BOS')
            ->assertSee('Bantuan Puskesmas')
            ->assertSee('Lihat 1 riwayat lainnya')
            ->getContent();

        $this->assertSame(1, substr_count($filteredObatHtml, '<table'));

        $obatMasuk = ObatMasuk::where('id_obat', $obat->id_obat)->firstOrFail();
        $oldJumlah = $obatMasuk->jumlah;
        $this->put(route('obat_masuk.update', $obatMasuk->id_obat_masuk), [
            'id_obat' => $obat->id_obat,
            'id_petugas' => $petugasUser->petugas->id_petugas,
            'tanggal_masuk' => now()->toDateString(),
            'jumlah' => $oldJumlah + 3,
            'sumber_obat' => 'Dana BOS Revisi',
        ])->assertRedirect(route('obat.index'));

        $this->assertSame(23, $obat->fresh()->stok_obat);

        // Siswa mendaftar kunjungan lalu petugas memberi obat dari halaman kunjungan/pemeriksaan
        $this->actingAs($siswaUser)->post(route('ruang_siswa.kunjungan.store'), [
            'tanggal_kunjungan' => now()->toDateString(),
            'waktu_kunjungan' => '11:00',
            'keluhan' => 'Mual setelah istirahat',
        ])->assertRedirect(route('ruang_siswa.riwayat'));

        $kunjungan = Kunjungan::latest('id_kunjungan')->firstOrFail();

        $this->actingAs($petugasUser);

        // Coba beri obat melebihi stok (30 > 23) harus gagal & stok tidak berubah
        $this->from(route('kunjungan.show', $kunjungan->id_kunjungan))
            ->post(route('obat_diberikan.store'), [
                'id_kunjungan' => $kunjungan->id_kunjungan,
                'id_obat' => $obat->id_obat,
                'jumlah' => 30,
                'aturan_pemberian' => '1x1 sebelum makan',
                'redirect_to' => 'kunjungan',
            ])
            ->assertSessionHasErrors('jumlah');

        $this->assertSame(23, $obat->fresh()->stok_obat);

        // Beri obat valid (2 tablet) -> stok jadi 21, junction table tercatat
        $this->post(route('obat_diberikan.store'), [
            'id_kunjungan' => $kunjungan->id_kunjungan,
            'id_obat' => $obat->id_obat,
            'jumlah' => 2,
            'aturan_pemberian' => '1x1 sesudah makan',
            'redirect_to' => 'kunjungan',
        ])->assertRedirect(route('kunjungan.show', $kunjungan->id_kunjungan));

        $this->assertSame(21, $obat->fresh()->stok_obat);
        $this->assertCount(1, $kunjungan->fresh()->daftarObat);
    }

    public function test_admin_and_petugas_can_export_pdf_and_formatted_excel(): void
    {
        $this->seed(DatabaseSeeder::class);
        $adminUser = User::where('username', 'admin')->firstOrFail();

        $this->actingAs($adminUser);

        $this->get(route('export.siswa.pdf'))->assertOk();
        $this->get(route('export.obat.pdf'))->assertOk();
        $this->get(route('export.kunjungan.pdf'))->assertOk();

        $siswaResponse = $this->get(route('export.siswa.excel'))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        $siswaSheet = $this->loadSpreadsheetFromResponse($siswaResponse)->getActiveSheet();
        $this->assertSame('LAPORAN DATA SISWA - MEDISPACE UKS', $siswaSheet->getCell('A1')->getValue());
        $this->assertSame('No', $siswaSheet->getCell('A4')->getValue());
        $this->assertSame('NIS', $siswaSheet->getCell('B4')->getValue());
        $this->assertSame('14/05/2009', $siswaSheet->getCell('E5')->getValue());
        $this->assertSame(Border::BORDER_MEDIUM, $siswaSheet->getStyle('A5')->getBorders()->getLeft()->getBorderStyle());
        $this->assertSame(Border::BORDER_THIN, $siswaSheet->getStyle('B5')->getBorders()->getLeft()->getBorderStyle());
        $this->assertGreaterThan(10, $siswaSheet->getColumnDimension('C')->getWidth());

        $obatResponse = $this->get(route('export.obat.excel'))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        $obatSheet = $this->loadSpreadsheetFromResponse($obatResponse)->getActiveSheet();
        $this->assertSame('LAPORAN DATA & PERSEDIAAN OBAT UKS - MEDISPACE', $obatSheet->getCell('A1')->getValue());
        $this->assertSame('Stok', $obatSheet->getCell('E4')->getValue());
        $this->assertSame('#,##0', $obatSheet->getStyle('E5')->getNumberFormat()->getFormatCode());

        $kunjunganResponse = $this->get(route('export.kunjungan.excel'))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        $kunjunganSheet = $this->loadSpreadsheetFromResponse($kunjunganResponse)->getActiveSheet();
        $this->assertSame('LAPORAN KUNJUNGAN & PEMERIKSAAN UKS - MEDISPACE', $kunjunganSheet->getCell('A1')->getValue());
        $this->assertSame('Obat Diberikan', $kunjunganSheet->getCell('I4')->getValue());
    }

    private function loadSpreadsheetFromResponse(TestResponse $response): Spreadsheet
    {
        $tempFile = tempnam(sys_get_temp_dir(), 'medispace_xlsx_');
        file_put_contents($tempFile, $response->streamedContent());

        try {
            return IOFactory::load($tempFile);
        } finally {
            @unlink($tempFile);
        }
    }
}

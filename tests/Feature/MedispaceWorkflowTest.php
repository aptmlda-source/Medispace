<?php

namespace Tests\Feature;

use App\Models\KategoriObat;
use App\Models\Kelas;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Petugas;
use App\Models\Rayon;
use App\Models\Siswa;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
    }

    public function test_petugas_can_crud_master_data_with_search_and_sort(): void
    {
        $this->seed(DatabaseSeeder::class);
        $petugasUser = User::where('username', 'petugas')->firstOrFail();

        $this->actingAs($petugasUser);

        // Petugas tidak boleh kelola data petugas (hanya admin)
        $this->get(route('petugas.index'))->assertForbidden();

        // Petugas bisa tambah rayon, kelas, dan siswa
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
                'password' => 'password123',
                'role' => 'petugas',
            ])
            ->assertRedirect(route('petugas.index'));

        $petugas = Petugas::where('username', 'rina_uks')->firstOrFail();
        $user = User::where('username', 'rina_uks')->firstOrFail();

        $this->assertSame($user->id, $petugas->user_id);
        $this->assertSame('petugas', $user->role);
    }

    public function test_kunjungan_pemeriksaan_obat_masuk_and_junction_table_transactions(): void
    {
        $this->seed(DatabaseSeeder::class);
        $petugasUser = User::where('username', 'petugas')->firstOrFail();
        $siswa = Siswa::firstOrFail();
        $kategori = KategoriObat::firstOrFail();

        $this->actingAs($petugasUser);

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

        // Obat masuk +5 -> stok jadi 15
        $this->post(route('obat_masuk.store'), [
            'id_obat' => $obat->id_obat,
            'tanggal_masuk' => now()->toDateString(),
            'jumlah' => 5,
            'sumber_obat' => 'Dana BOS',
            'deskripsi' => 'Tambahan stok',
        ])->assertRedirect(route('obat_masuk.index'));

        $this->assertSame(15, $obat->fresh()->stok_obat);

        // Catat kunjungan -> detail pemeriksaan -> beri obat (junction table)
        $this->post(route('kunjungan.store'), [
            'id_siswa' => $siswa->id_siswa,
            'tanggal_kunjungan' => now()->toDateString(),
            'waktu_kunjungan' => '11:00',
            'keluhan' => 'Mual setelah istirahat',
        ]);

        $kunjungan = Kunjungan::latest('id_kunjungan')->firstOrFail();

        $this->assertDatabaseHas('kunjungan', [
            'id_kunjungan' => $kunjungan->id_kunjungan,
            'id_siswa' => $siswa->id_siswa,
            'keluhan' => 'Mual setelah istirahat',
        ]);

        $this->post(route('detail_pemeriksaan.store'), [
            'id_kunjungan' => $kunjungan->id_kunjungan,
            'suhu_tubuh' => 36.7,
            'tekanan_darah' => '110/70',
            'kondisi_siswa' => 'Agak lemas',
            'tindakan' => 'Istirahat dan beri obat mual',
            'redirect_to' => 'kunjungan',
        ])->assertRedirect(route('kunjungan.show', $kunjungan->id_kunjungan));

        // Coba beri obat melebihi stok (20 > 15) harus gagal & stok tidak berubah
        $this->from(route('kunjungan.show', $kunjungan->id_kunjungan))
            ->post(route('obat_diberikan.store'), [
                'id_kunjungan' => $kunjungan->id_kunjungan,
                'id_obat' => $obat->id_obat,
                'jumlah' => 20,
                'aturan_pemberian' => '1x1 sebelum makan',
                'redirect_to' => 'kunjungan',
            ])
            ->assertSessionHasErrors('jumlah');

        $this->assertSame(15, $obat->fresh()->stok_obat);

        // Beri obat valid (2 tablet) -> stok jadi 13, junction table tercatat
        $this->post(route('obat_diberikan.store'), [
            'id_kunjungan' => $kunjungan->id_kunjungan,
            'id_obat' => $obat->id_obat,
            'jumlah' => 2,
            'aturan_pemberian' => '1x1 sesudah makan',
            'redirect_to' => 'kunjungan',
        ])->assertRedirect(route('kunjungan.show', $kunjungan->id_kunjungan));

        $this->assertSame(13, $obat->fresh()->stok_obat);
        $this->assertCount(1, $kunjungan->fresh()->daftarObat);
    }

    public function test_petugas_can_export_pdf_and_excel(): void
    {
        $this->seed(DatabaseSeeder::class);
        $petugasUser = User::where('username', 'petugas')->firstOrFail();

        $this->actingAs($petugasUser);

        $this->get(route('export.siswa.pdf'))->assertOk();
        $this->get(route('export.obat.pdf'))->assertOk();
        $this->get(route('export.kunjungan.pdf'))->assertOk();

        $this->get(route('export.siswa.excel'))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        $this->get(route('export.obat.excel'))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        $this->get(route('export.kunjungan.excel'))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }
}

<?php

namespace Tests\Feature;

use App\Models\DetailPemeriksaan;
use App\Models\KategoriObat;
use App\Models\Kelas;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Rayon;
use App\Models\Siswa;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QaRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_users_are_redirected_from_guest_auth_pages_and_login_is_rate_limited(): void
    {
        $this->seed(DatabaseSeeder::class);
        $adminUser = User::where('username', 'admin')->firstOrFail();

        $this->actingAs($adminUser)
            ->get(route('login'))
            ->assertRedirect('/dashboard');

        $this->actingAs($adminUser)
            ->get(route('register'))
            ->assertRedirect('/dashboard');

        auth()->logout();

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->from(route('login'))
                ->post(route('login.proses'), [
                    'username' => 'admin',
                    'password' => 'wrong-password',
                ])
                ->assertSessionHasErrors('username');
        }

        $this->from(route('login'))
            ->post(route('login.proses'), [
                'username' => 'admin',
                'password' => 'admin123',
            ])
            ->assertSessionHasErrors('username');
    }

    public function test_self_registered_user_cannot_spoof_unlinked_siswa_by_name_or_nis(): void
    {
        $this->seed(DatabaseSeeder::class);
        $unlinkedSiswa = Siswa::whereNull('user_id')->firstOrFail();

        $this->post(route('register.proses'), [
            'name' => $unlinkedSiswa->nama_siswa,
            'username' => $unlinkedSiswa->nis,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('home'));

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Belum ada riwayat kunjungan UKS yang terhubung dengan akunmu.')
            ->assertDontSee($unlinkedSiswa->kelas->nama_kelas);

        $this->get(route('ruang_siswa.riwayat'))
            ->assertOk()
            ->assertSee('Data siswa belum terhubung')
            ->assertDontSee($unlinkedSiswa->nis);

        $this->from(route('ruang_siswa.riwayat'))
            ->post(route('ruang_siswa.kunjungan.store'), [
                'tanggal_kunjungan' => now()->toDateString(),
                'waktu_kunjungan' => '10:00',
                'keluhan' => 'Uji akses tidak sah',
            ])
            ->assertSessionHasErrors('siswa');
    }

    public function test_siswa_filter_by_kelas_and_search_does_not_leak_other_kelas(): void
    {
        $this->seed(DatabaseSeeder::class);
        $adminUser = User::where('username', 'admin')->firstOrFail();

        $kelas1 = Kelas::orderBy('id_kelas')->firstOrFail();
        $siswaOtherKelas = Siswa::where('id_kelas', '!=', $kelas1->id_kelas)->firstOrFail();

        $response = $this->actingAs($adminUser)
            ->get(route('siswa.index', [
                'kelas' => $kelas1->id_kelas,
                'search' => $siswaOtherKelas->nama_siswa,
            ]))
            ->assertOk();

        $response->assertDontSee($siswaOtherKelas->nis);
    }

    public function test_detail_pemeriksaan_prevents_duplicate_for_same_kunjungan(): void
    {
        $this->seed(DatabaseSeeder::class);
        $petugasUser = User::where('username', 'petugas')->firstOrFail();
        $kunjunganWithDetail = Kunjungan::has('detailPemeriksaan')->firstOrFail();

        $this->actingAs($petugasUser)
            ->from(route('detail_pemeriksaan.create'))
            ->post(route('detail_pemeriksaan.store'), [
                'id_kunjungan' => $kunjunganWithDetail->id_kunjungan,
                'suhu_tubuh' => 37.0,
                'tekanan_darah' => '110/70',
                'kondisi_siswa' => 'Duplikat pemeriksaan',
                'tindakan' => 'Observasi',
            ])
            ->assertSessionHasErrors('id_kunjungan');

        $this->assertSame(1, DetailPemeriksaan::where('id_kunjungan', $kunjunganWithDetail->id_kunjungan)->count());
    }

    public function test_delete_handlers_guard_foreign_key_relations_and_restore_obat_stock(): void
    {
        $this->seed(DatabaseSeeder::class);
        $adminUser = User::where('username', 'admin')->firstOrFail();

        $this->actingAs($adminUser);

        $kategori = KategoriObat::has('obat')->firstOrFail();
        $this->delete(route('kategori_obat.destroy', $kategori->id_kategori))
            ->assertRedirect(route('kategori_obat.index'))
            ->assertSessionHasErrors('error');
        $this->assertDatabaseHas('kategori_obat', ['id_kategori' => $kategori->id_kategori]);

        $siswa = Siswa::has('kunjungan')->firstOrFail();
        $this->delete(route('siswa.destroy', $siswa->id_siswa))
            ->assertRedirect(route('siswa.index'))
            ->assertSessionHasErrors('error');
        $this->assertDatabaseHas('siswa', ['id_siswa' => $siswa->id_siswa]);

        $kelas = Kelas::has('siswa')->firstOrFail();
        $this->delete(route('kelas.destroy', $kelas->id_kelas))
            ->assertRedirect(route('kelas.index'))
            ->assertSessionHasErrors('error');
        $this->assertDatabaseHas('kelas', ['id_kelas' => $kelas->id_kelas]);

        $rayon = Rayon::has('siswa')->firstOrFail();
        $this->delete(route('rayon.destroy', $rayon->id_rayon))
            ->assertRedirect(route('rayon.index'))
            ->assertSessionHasErrors('error');
        $this->assertDatabaseHas('rayon', ['id_rayon' => $rayon->id_rayon]);

        $obatUsed = Obat::has('obatMasuk')->firstOrFail();
        $this->delete(route('obat.destroy', $obatUsed->id_obat))
            ->assertRedirect(route('obat.index'))
            ->assertSessionHasErrors('error');
        $this->assertDatabaseHas('obat', ['id_obat' => $obatUsed->id_obat]);

        // Deleting a kunjungan with obatDiberikan restores medicine stock
        $kunjungan = Kunjungan::has('obatDiberikan')->firstOrFail();
        $pemberian = $kunjungan->obatDiberikan()->firstOrFail();
        $stokBefore = $pemberian->obat->stok_obat;

        $this->delete(route('kunjungan.destroy', $kunjungan->id_kunjungan))
            ->assertRedirect(route('kunjungan.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('kunjungan', ['id_kunjungan' => $kunjungan->id_kunjungan]);
        $this->assertSame($stokBefore + $pemberian->jumlah, $pemberian->obat->fresh()->stok_obat);
    }

    public function test_kunjungan_update_validates_time_format_and_obat_index_has_create_link(): void
    {
        $this->seed(DatabaseSeeder::class);
        $petugasUser = User::where('username', 'petugas')->firstOrFail();
        $kunjungan = Kunjungan::firstOrFail();

        $this->actingAs($petugasUser)
            ->from(route('kunjungan.edit', $kunjungan->id_kunjungan))
            ->put(route('kunjungan.update', $kunjungan->id_kunjungan), [
                'id_siswa' => $kunjungan->id_siswa,
                'id_petugas' => $kunjungan->id_petugas,
                'tanggal_kunjungan' => '2026-12-10',
                'waktu_kunjungan' => 'not-a-time',
                'keluhan' => 'Demam ringan',
            ])
            ->assertSessionHasErrors('waktu_kunjungan');

        $this->actingAs($petugasUser)
            ->get(route('obat.index'))
            ->assertOk()
            ->assertSee(route('obat.create'))
            ->assertSee('Tambah Obat');
    }
}

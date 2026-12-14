<?php

namespace Tests\Feature;

use App\Models\DetailPemeriksaan;
use App\Models\Kelas;
use App\Models\Rayon;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LaporanAndProfilTest extends TestCase
{
    use RefreshDatabase;

    public function test_laporan_renders_all_tabs_including_pemberian_and_filters(): void
    {
        $this->seed(DatabaseSeeder::class);
        $adminUser = User::where('username', 'admin')->firstOrFail();
        $rayon = Rayon::firstOrFail();
        $kelas = Kelas::firstOrFail();

        $this->actingAs($adminUser);

        $this->get(route('laporan.index'))
            ->assertOk()
            ->assertSee('Laporan UKS')
            ->assertSee('Rekap kunjungan per rayon')
            ->assertSee('Unduh Excel')
            ->assertSee('Cetak PDF');

        $this->get(route('laporan.index', ['tab' => 'obat']))
            ->assertOk()
            ->assertSee('Rincian persediaan obat')
            ->assertSee('Paracetamol 500mg');

        $this->get(route('laporan.index', ['tab' => 'pemberian']))
            ->assertOk()
            ->assertSee('Riwayat pemberian obat')
            ->assertSee('Paracetamol 500mg')
            ->assertSee('1 tablet setelah makan');

        foreach (['bulan_ini', '30_hari', '7_hari'] as $periode) {
            $this->get(route('laporan.index', [
                'tab' => 'kunjungan',
                'periode' => $periode,
                'id_rayon' => $rayon->id_rayon,
                'id_kelas' => $kelas->id_kelas,
            ]))->assertOk();
        }
    }

    public function test_profil_renders_and_validates_old_password_on_password_change(): void
    {
        $this->seed(DatabaseSeeder::class);
        $adminUser = User::where('username', 'admin')->firstOrFail();

        $this->actingAs($adminUser)
            ->get(route('profil.index'))
            ->assertOk()
            ->assertSee('Profil Saya')
            ->assertSee('Informasi Akun')
            ->assertSee('Password Lama')
            ->assertSee('PTG-');

        // Update nama & username tanpa mengisi password tidak memerlukan password lama
        $this->actingAs($adminUser)
            ->put(route('profil.update'), [
                'name' => 'Nadia Safitri',
                'username' => 'nadia_safitri',
            ])
            ->assertRedirect(route('profil.index'));

        $adminUser->refresh();
        $this->assertSame('Nadia Safitri', $adminUser->name);
        $this->assertSame('nadia_safitri', $adminUser->username);
        $this->assertSame('Nadia Safitri', $adminUser->petugas?->nama_petugas);

        // Password lama salah -> gagal validasi & password tidak berubah
        $this->actingAs($adminUser)
            ->from(route('profil.index'))
            ->put(route('profil.update'), [
                'name' => 'Nadia Safitri',
                'username' => 'nadia_safitri',
                'current_password' => 'salah1234',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertRedirect(route('profil.index'))
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('admin123', $adminUser->fresh()->password));

        // Password lama kosong saat mengisi password baru -> gagal validasi
        $this->actingAs($adminUser)
            ->from(route('profil.index'))
            ->put(route('profil.update'), [
                'name' => 'Nadia Safitri',
                'username' => 'nadia_safitri',
                'current_password' => '',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertRedirect(route('profil.index'))
            ->assertSessionHasErrors('current_password');

        // Konfirmasi password tidak sama -> gagal validasi
        $this->actingAs($adminUser)
            ->from(route('profil.index'))
            ->put(route('profil.update'), [
                'name' => 'Nadia Safitri',
                'username' => 'nadia_safitri',
                'current_password' => 'admin123',
                'password' => 'newpassword123',
                'password_confirmation' => 'berbeda123',
            ])
            ->assertRedirect(route('profil.index'))
            ->assertSessionHasErrors('password');

        // Password lama benar & konfirmasi cocok -> berhasil dan tersimpan dalam bentuk hash
        $this->actingAs($adminUser)
            ->put(route('profil.update'), [
                'name' => 'Nadia Safitri',
                'username' => 'nadia_safitri',
                'current_password' => 'admin123',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertRedirect(route('profil.index'));

        $updatedPassword = $adminUser->fresh()->password;
        $this->assertNotSame('newpassword123', $updatedPassword);
        $this->assertTrue(Hash::check('newpassword123', $updatedPassword));

        $siswaUser = User::where('username', 'siswa')->firstOrFail();
        $this->actingAs($siswaUser)
            ->get(route('profil.index'))
            ->assertOk()
            ->assertSee('NIS 12309001')
            ->assertSee('Password Lama');
    }

    public function test_detail_pemeriksaan_index_has_detail_button_and_show_page_renders(): void
    {
        $this->seed(DatabaseSeeder::class);
        $petugasUser = User::where('username', 'petugas')->firstOrFail();
        $pemeriksaan = DetailPemeriksaan::firstOrFail();

        $this->actingAs($petugasUser)
            ->get(route('detail_pemeriksaan.index'))
            ->assertOk()
            ->assertSee(route('detail_pemeriksaan.show', $pemeriksaan->id_detail))
            ->assertSee('Detail');

        $this->actingAs($petugasUser)
            ->get(route('detail_pemeriksaan.show', $pemeriksaan->id_detail))
            ->assertOk()
            ->assertSee('Detail Pemeriksaan '.$pemeriksaan->id_detail)
            ->assertSee($pemeriksaan->kondisi_siswa)
            ->assertSee($pemeriksaan->tindakan)
            ->assertSee('Obat yang Diberikan');
    }
}

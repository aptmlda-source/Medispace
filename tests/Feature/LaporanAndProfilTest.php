<?php

namespace Tests\Feature;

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

    public function test_laporan_renders_all_tabs_and_filters(): void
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
            ->assertSee('Ringkasan siap untuk evaluasi sekolah.')
            ->assertSee('Unduh Excel')
            ->assertSee('Cetak PDF');

        $this->get(route('laporan.index', ['tab' => 'obat']))
            ->assertOk()
            ->assertSee('Rincian persediaan obat')
            ->assertSee('Paracetamol 500mg');

        $this->get(route('laporan.index', ['tab' => 'pemberian']))
            ->assertOk()
            ->assertSee('Riwayat pemberian obat');

        foreach (['bulan_ini', '30_hari', '7_hari'] as $periode) {
            $this->get(route('laporan.index', [
                'tab' => 'kunjungan',
                'periode' => $periode,
                'id_rayon' => $rayon->id_rayon,
                'id_kelas' => $kelas->id_kelas,
            ]))->assertOk();
        }
    }

    public function test_profil_renders_for_roles_and_supports_profile_and_security_updates(): void
    {
        $this->seed(DatabaseSeeder::class);
        $adminUser = User::where('username', 'admin')->firstOrFail();

        $this->actingAs($adminUser)
            ->get(route('profil.index'))
            ->assertOk()
            ->assertSee('Profil saya')
            ->assertSee('Informasi akun')
            ->assertSee('Aktivitas terbaru')
            ->assertSee('PTG-');

        $this->actingAs($adminUser)
            ->put(route('profil.update'), [
                'form_section' => 'profile',
                'name' => 'Nadia Safitri',
                'username' => 'nadia_safitri',
            ])
            ->assertRedirect(route('profil.index'));

        $adminUser->refresh();
        $this->assertSame('Nadia Safitri', $adminUser->name);
        $this->assertSame('nadia_safitri', $adminUser->username);
        $this->assertSame('Nadia Safitri', $adminUser->petugas?->nama_petugas);

        $this->actingAs($adminUser)
            ->put(route('profil.update'), [
                'form_section' => 'security',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertRedirect(route('profil.index', ['tab' => 'keamanan']));

        $this->assertTrue(Hash::check('newpassword123', $adminUser->fresh()->password));

        $siswaUser = User::where('username', 'siswa')->firstOrFail();
        $this->actingAs($siswaUser)
            ->get(route('profil.index'))
            ->assertOk()
            ->assertSee('NIS 12309001')
            ->assertSee('Aktivitas terbaru');
    }

    public function test_detail_pemeriksaan_index_has_detail_button_and_show_page_renders(): void
    {
        $this->seed(DatabaseSeeder::class);
        $petugasUser = User::where('username', 'petugas')->firstOrFail();
        $pemeriksaan = \App\Models\DetailPemeriksaan::firstOrFail();

        $this->actingAs($petugasUser)
            ->get(route('detail_pemeriksaan.index'))
            ->assertOk()
            ->assertSee(route('detail_pemeriksaan.show', $pemeriksaan->id_detail))
            ->assertSee('Detail');

        $this->actingAs($petugasUser)
            ->get(route('detail_pemeriksaan.show', $pemeriksaan->id_detail))
            ->assertOk()
            ->assertSee('Detail Pemeriksaan #'.$pemeriksaan->id_detail)
            ->assertSee($pemeriksaan->kondisi_siswa)
            ->assertSee($pemeriksaan->tindakan);
    }
}

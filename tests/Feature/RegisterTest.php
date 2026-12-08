<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_page_can_be_rendered(): void
    {
        $response = $this->get(route('register'));

        $response->assertOk();
        $response->assertSee('Buat akun baru.');
        $response->assertSee('name="name"', false);
        $response->assertSee('name="username"', false);
        $response->assertSee('name="password"', false);
        $response->assertSee('name="password_confirmation"', false);
    }

    public function test_user_can_register_as_siswa_without_email(): void
    {
        $response = $this->post(route('register.proses'), [
            'name' => 'Budi Santoso',
            'username' => 'budi_santoso',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('success');

        $user = User::where('username', 'budi_santoso')->first();
        $this->assertNotNull($user);
        $this->assertSame('Budi Santoso', $user->name);
        $this->assertSame('siswa', $user->role);
        $this->assertNull($user->email);
        $this->assertTrue(Hash::check('password123', $user->password));
        $this->assertAuthenticatedAs($user);
    }

    public function test_register_validates_required_and_unique_fields(): void
    {
        User::factory()->create([
            'username' => 'siswa_terdaftar',
        ]);

        $response = $this->from(route('register'))->post(route('register.proses'), [
            'name' => '',
            'username' => 'siswa_terdaftar',
            'password' => '123',
            'password_confirmation' => '456',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors(['name', 'username', 'password']);
        $this->assertGuest();
    }

    public function test_registered_user_can_login_with_username_and_password(): void
    {
        $this->post(route('register.proses'), [
            'name' => 'Siti Aminah',
            'username' => 'siti_aminah',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();

        $loginResponse = $this->post(route('login.proses'), [
            'username' => 'siti_aminah',
            'password' => 'rahasia123',
        ]);

        $loginResponse->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }
}

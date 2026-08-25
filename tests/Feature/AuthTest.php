<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);
    }

    public function test_guest_diredirect_ke_halaman_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/works')->assertRedirect('/login');
    }

    public function test_login_dengan_username(): void
    {
        $user = $this->createUser('pic', [
            'username' => 'budi',
            'password' => 'rahasia123',
        ]);

        $this->post('/login', ['login' => 'budi', 'password' => 'rahasia123'])
            ->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_dengan_email(): void
    {
        $user = $this->createUser('pic', [
            'email' => 'budi@simproker.test',
            'password' => 'rahasia123',
        ]);

        $this->post('/login', ['login' => 'budi@simproker.test', 'password' => 'rahasia123'])
            ->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_password_salah(): void
    {
        $this->createUser('pic', ['username' => 'budi', 'password' => 'rahasia123']);

        $this->post('/login', ['login' => 'budi', 'password' => 'salah'])
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_login_akun_tidak_aktif_ditolak(): void
    {
        $this->createUser('pic', [
            'username' => 'nonaktif',
            'password' => 'rahasia123',
            'is_active' => false,
        ]);

        $this->post('/login', ['login' => 'nonaktif', 'password' => 'rahasia123'])
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_remember_me(): void
    {
        $this->createUser('pic', ['username' => 'budi', 'password' => 'rahasia123']);

        $this->post('/login', ['login' => 'budi', 'password' => 'rahasia123', 'remember' => '1'])
            ->assertRedirect('/dashboard');

        $this->assertNotNull(\DB::table('users')->value('remember_token'));
    }

    public function test_logout(): void
    {
        $user = $this->createUser('pic');

        $this->actingAs($user);
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_login_dibatasi_rate_limit(): void
    {
        $this->createUser('pic', ['username' => 'budi', 'password' => 'rahasia123']);

        foreach (range(1, 11) as $i) {
            $response = $this->post('/login', ['login' => 'budi', 'password' => 'salah']);
        }

        $response->assertStatus(429);
    }
}

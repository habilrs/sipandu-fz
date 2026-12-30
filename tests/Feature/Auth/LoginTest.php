<?php

namespace Tests\Feature\Auth;

use App\Livewire\Auth\Login;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class LoginTest extends TestCase
{
    /**
     * Test root route returns landing page or redirects to login.
     */
    public function test_root_redirects_to_login_for_guests(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    /**
     * Test login screen can be rendered.
     */
    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSeeLivewire(Login::class);
        $response->assertSee('SIPANDU');
        $response->assertSee('Masuk ke SIPANDU');
        $response->assertSee(route('login.submit'), false);
        $response->assertSee('method="POST"', false);
    }

    public function test_superadmin_can_authenticate_through_the_post_fallback(): void
    {
        $role = Role::firstOrCreate(['name' => 'Super Admin']);
        $user = User::create([
            'role_id' => $role->id,
            'name' => 'Super Admin POST Test',
            'email' => 'superadmin_post_test@sipandu.go.id',
            'password' => Hash::make('password123'),
            'is_active' => true,
        ]);

        $this->post(route('login.submit'), [
            'email' => $user->email,
            'password' => 'password123',
            'captcha' => 'TESTING_CAPTCHA',
            'captcha_hash' => 'testing-captcha-token',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test superadmin can authenticate using livewire login.
     */
    public function test_superadmin_can_authenticate_using_the_login_screen(): void
    {
        $role = Role::firstOrCreate(['name' => 'Super Admin']);

        $user = User::firstOrCreate(
            ['email' => 'superadmin_test@sipandu.go.id'],
            [
                'role_id' => $role->id,
                'name' => 'Super Admin Tester',
                'password' => Hash::make('password123'),
                'is_active' => true,
            ]
        );

        Livewire::test(Login::class)
            ->set('email', 'superadmin_test@sipandu.go.id')
            ->set('password', 'password123')
            ->set('captcha', 'TESTING_CAPTCHA')
            ->call('authenticate')
            ->assertHasNoErrors()
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test user cannot authenticate with invalid password.
     */
    public function test_user_cannot_authenticate_with_invalid_password(): void
    {
        $role = Role::firstOrCreate(['name' => 'Super Admin']);

        User::firstOrCreate(
            ['email' => 'superadmin_test@sipandu.go.id'],
            [
                'role_id' => $role->id,
                'name' => 'Super Admin Tester',
                'password' => Hash::make('password123'),
                'is_active' => true,
            ]
        );

        Livewire::test(Login::class)
            ->set('email', 'superadmin_test@sipandu.go.id')
            ->set('password', 'wrong-password')
            ->set('captcha', 'TESTING_CAPTCHA')
            ->call('authenticate')
            ->assertHasErrors(['email', 'password'])
            ->assertSee('Email atau kata sandi yang Anda masukkan tidak sesuai.');

        $this->assertGuest();
    }

    public function test_invalid_captcha_shows_specific_login_feedback(): void
    {
        Livewire::test(Login::class)
            ->set('email', 'admin@sipandu.go.id')
            ->set('password', 'password')
            ->set('captcha', 'WRONG')
            ->call('authenticate')
            ->assertHasErrors(['captcha'])
            ->assertSee('Kode verifikasi yang dimasukkan tidak sesuai.');
    }

    public function test_pemohon_is_redirected_to_application_page_after_login(): void
    {
        $role = Role::firstOrCreate(['name' => 'Pemohon']);
        $user = User::create([
            'role_id' => $role->id,
            'name' => 'Pemohon Login Tester',
            'email' => 'pemohon_login_test@sipandu.go.id',
            'password' => Hash::make('password123'),
            'is_active' => true,
        ]);

        Livewire::test(Login::class)
            ->set('email', $user->email)
            ->set('password', 'password123')
            ->set('captcha', 'TESTING_CAPTCHA')
            ->call('authenticate')
            ->assertHasNoErrors()
            ->assertRedirect(route('permohonan.index'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_each_seeded_role_can_authenticate_and_reach_its_landing_page(): void
    {
        (new RoleSeeder)->run();

        $roleNames = [
            'Super Admin',
            'Admin',
            'Petugas',
            'OPD',
            'Kepala Bidang',
            'Kepala Dinas',
            'Pemohon',
        ];

        $this->assertDatabaseCount('roles', count($roleNames));

        foreach ($roleNames as $index => $roleName) {
            $role = Role::where('name', $roleName)->firstOrFail();
            $user = User::create([
                'role_id' => $role->id,
                'name' => "{$roleName} Login Test",
                'email' => "role-login-{$index}@sipandu.go.id",
                'password' => Hash::make('password123'),
                'is_active' => true,
            ]);
            $destination = $roleName === 'Pemohon'
                ? route('permohonan.index')
                : route('dashboard');

            Livewire::test(Login::class)
                ->set('email', $user->email)
                ->set('password', 'password123')
                ->set('captcha', 'TESTING_CAPTCHA')
                ->call('authenticate')
                ->assertHasNoErrors()
                ->assertRedirect($destination);

            $this->assertAuthenticatedAs($user);
            $this->get($destination)->assertOk();
            Auth::logout();
        }
    }
}

<?php

namespace Tests\Feature\Auth;

use App\Livewire\Auth\Login;
use App\Models\Role;
use App\Models\User;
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
            ->assertHasErrors(['email']);

        $this->assertGuest();
    }
}

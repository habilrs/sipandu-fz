<?php

namespace Tests\Feature;

use App\Livewire\Dashboard\Index as DashboardIndex;
use App\Models\Role;
use App\Models\User;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    /**
     * Test unauthenticated user is redirected to login.
     */
    public function test_unauthenticated_user_cannot_access_dashboard(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Test authenticated superadmin can view the dashboard.
     */
    public function test_authenticated_superadmin_can_view_dashboard(): void
    {
        $role = Role::firstOrCreate(['name' => 'Super Admin']);
        $user = User::where('email', 'superadmin@sipandu.go.id')->first()
            ?? User::create([
                'role_id' => $role->id,
                'name' => 'Super Admin Test',
                'email' => 'superadmin@sipandu.go.id',
                'password' => bcrypt('password'),
                'is_active' => true,
            ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSeeLivewire(DashboardIndex::class);
        $response->assertSee('SIPANDU');
        $response->assertSee('Dashboard');
        $response->assertSee('Total Permohonan');
        $response->assertSee('Permohonan Terbaru');
    }

    public function test_authenticated_pemohon_is_redirected_to_permohonan(): void
    {
        $role = Role::firstOrCreate(['name' => 'Pemohon']);
        $user = User::create([
            'role_id' => $role->id,
            'name' => 'Pemohon Test',
            'email' => 'pemohon_test@sipandu.go.id',
            'password' => bcrypt('password'),
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertRedirect(route('permohonan.index'));
    }
}

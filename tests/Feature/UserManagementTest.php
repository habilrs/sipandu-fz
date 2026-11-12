<?php

namespace Tests\Feature;

use App\Livewire\Users\UserIndex;
use App\Models\Opd;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    protected User $superAdmin;

    protected Role $superAdminRole;

    protected Role $opdRole;

    protected Role $petugasRole;

    protected Opd $testOpd;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdminRole = Role::firstOrCreate(['name' => 'Super Admin']);
        $this->opdRole = Role::firstOrCreate(['name' => 'OPD']);
        $this->petugasRole = Role::firstOrCreate(['name' => 'Petugas']);

        $this->testOpd = Opd::firstOrCreate(
            ['nama' => 'Dinas Pekerjaan Umum dan Penataan Ruang'],
            ['alamat' => 'Jl. Muara Labuh', 'telepon' => '075512345', 'email' => 'dpupr@solselkab.go.id']
        );

        $this->superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@sipandu.go.id'],
            [
                'role_id' => $this->superAdminRole->id,
                'name' => 'Super Administrator',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );
    }

    /**
     * Test unauthenticated user is redirected to login.
     */
    public function test_unauthenticated_user_cannot_access_user_management(): void
    {
        $response = $this->get(route('users.index'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Test authenticated user can render user management page.
     */
    public function test_authenticated_user_can_view_user_management_page(): void
    {
        $response = $this->actingAs($this->superAdmin)->get(route('users.index'));

        $response->assertStatus(200);
        $response->assertSeeLivewire(UserIndex::class);
        $response->assertSee('Manajemen User');
        $response->assertSee('Tambah Pengguna Baru');
    }

    /**
     * Test OPD selection dropdown is visible only when role is OPD.
     */
    public function test_opd_dropdown_visibility_toggled_by_role(): void
    {
        Livewire::actingAs($this->superAdmin)
            ->test(UserIndex::class)
            ->call('create')
            ->set('role_id', $this->petugasRole->id)
            ->assertDontSee('Instansi OPD Terhubung')
            ->set('role_id', $this->opdRole->id)
            ->assertSee('Instansi OPD Terhubung')
            ->assertSee($this->testOpd->nama);
    }

    /**
     * Test creating a user with non-OPD role (opd_id must be null).
     */
    public function test_can_create_user_with_regular_role(): void
    {
        $uniqueEmail = 'petugas_'.uniqid().'@sipandu.go.id';

        Livewire::actingAs($this->superAdmin)
            ->test(UserIndex::class)
            ->call('create')
            ->set('name', 'Petugas Verifikasi')
            ->set('email', $uniqueEmail)
            ->set('password', 'password123')
            ->set('role_id', $this->petugasRole->id)
            ->set('phone', '081234567890')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('isModalOpen', false);

        $this->assertDatabaseHas('users', [
            'email' => $uniqueEmail,
            'name' => 'Petugas Verifikasi',
            'role_id' => $this->petugasRole->id,
            'opd_id' => null,
            'is_active' => 1,
        ]);
    }

    /**
     * Test creating a user with OPD role requires opd_id.
     */
    public function test_cannot_create_user_with_opd_role_without_opd(): void
    {
        $uniqueEmail = 'opd_invalid_'.uniqid().'@sipandu.go.id';

        Livewire::actingAs($this->superAdmin)
            ->test(UserIndex::class)
            ->call('create')
            ->set('name', 'Staf OPD Tanpa Instansi')
            ->set('email', $uniqueEmail)
            ->set('password', 'password123')
            ->set('role_id', $this->opdRole->id)
            ->set('opd_id', null)
            ->call('save')
            ->assertHasErrors(['opd_id' => 'required']);

        $this->assertDatabaseMissing('users', [
            'email' => $uniqueEmail,
        ]);
    }

    /**
     * Test creating a user with OPD role and valid opd_id succeeds.
     */
    public function test_can_create_user_with_opd_role_and_valid_opd(): void
    {
        $uniqueEmail = 'opd_valid_'.uniqid().'@sipandu.go.id';

        Livewire::actingAs($this->superAdmin)
            ->test(UserIndex::class)
            ->call('create')
            ->set('name', 'Admin DPUPR Teknis')
            ->set('email', $uniqueEmail)
            ->set('password', 'password123')
            ->set('role_id', $this->opdRole->id)
            ->set('opd_id', $this->testOpd->id)
            ->set('phone', '081399887766')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('isModalOpen', false);

        $this->assertDatabaseHas('users', [
            'email' => $uniqueEmail,
            'name' => 'Admin DPUPR Teknis',
            'role_id' => $this->opdRole->id,
            'opd_id' => $this->testOpd->id,
            'is_active' => 1,
        ]);
    }

    /**
     * Test updating an existing user.
     */
    public function test_can_edit_existing_user(): void
    {
        $user = User::create([
            'name' => 'User Lama',
            'email' => 'lama_'.uniqid().'@sipandu.go.id',
            'password' => Hash::make('password'),
            'role_id' => $this->petugasRole->id,
            'is_active' => true,
        ]);

        Livewire::actingAs($this->superAdmin)
            ->test(UserIndex::class)
            ->call('edit', $user->id)
            ->assertSet('userIdBeingEdited', $user->id)
            ->assertSet('name', 'User Lama')
            ->set('name', 'User Diperbarui')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('isModalOpen', false);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'User Diperbarui',
        ]);
    }

    /**
     * Test toggling active status.
     */
    public function test_can_toggle_active_status(): void
    {
        $user = User::create([
            'name' => 'User Toggle',
            'email' => 'toggle_'.uniqid().'@sipandu.go.id',
            'password' => Hash::make('password'),
            'role_id' => $this->petugasRole->id,
            'is_active' => true,
        ]);

        Livewire::actingAs($this->superAdmin)
            ->test(UserIndex::class)
            ->call('toggleActive', $user->id);

        $this->assertFalse((bool) $user->fresh()->is_active);

        Livewire::actingAs($this->superAdmin)
            ->test(UserIndex::class)
            ->call('toggleActive', $user->id);

        $this->assertTrue((bool) $user->fresh()->is_active);
    }

    /**
     * Test user cannot deactivate or delete self.
     */
    public function test_cannot_deactivate_or_delete_self(): void
    {
        Livewire::actingAs($this->superAdmin)
            ->test(UserIndex::class)
            ->call('toggleActive', $this->superAdmin->id)
            ->assertSee('Anda tidak dapat menonaktifkan akun sendiri.');

        $this->assertTrue((bool) $this->superAdmin->fresh()->is_active);

        Livewire::actingAs($this->superAdmin)
            ->test(UserIndex::class)
            ->call('confirmDelete', $this->superAdmin->id)
            ->assertSee('Anda tidak dapat menghapus akun Anda sendiri.');
    }

    /**
     * Test deleting another user.
     */
    public function test_can_delete_another_user(): void
    {
        $user = User::create([
            'name' => 'User Hapus',
            'email' => 'hapus_'.uniqid().'@sipandu.go.id',
            'password' => Hash::make('password'),
            'role_id' => $this->petugasRole->id,
            'is_active' => true,
        ]);

        Livewire::actingAs($this->superAdmin)
            ->test(UserIndex::class)
            ->call('confirmDelete', $user->id)
            ->assertSet('isDeleteModalOpen', true)
            ->assertSet('userIdBeingDeleted', $user->id)
            ->call('delete')
            ->assertSet('isDeleteModalOpen', false);

        $this->assertDatabaseMissing('users', [
            'id' => $user->id,
        ]);
    }
}

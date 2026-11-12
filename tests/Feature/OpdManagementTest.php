<?php

namespace Tests\Feature;

use App\Livewire\Opd\OpdIndex;
use App\Models\Opd;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class OpdManagementTest extends TestCase
{
    protected User $superAdmin;

    protected Role $superAdminRole;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdminRole = Role::firstOrCreate(['name' => 'Super Admin']);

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
    public function test_unauthenticated_user_cannot_access_opd_page(): void
    {
        $response = $this->get(route('opd.index'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Test authenticated user can render OPD management page.
     */
    public function test_authenticated_user_can_view_opd_page(): void
    {
        $response = $this->actingAs($this->superAdmin)->get(route('opd.index'));

        $response->assertStatus(200);
        $response->assertSeeLivewire(OpdIndex::class);
        $response->assertSee('Manajemen OPD');
        $response->assertSee('Tambah OPD Baru');
    }

    /**
     * Test creating a new OPD.
     */
    public function test_can_create_opd(): void
    {
        $namaOpd = 'Dinas Pertanian dan Perkebunan '.uniqid();

        Livewire::actingAs($this->superAdmin)
            ->test(OpdIndex::class)
            ->call('create')
            ->set('nama', $namaOpd)
            ->set('singkatan', 'Distanbun')
            ->set('email', 'pertanian@solokselatankab.go.id')
            ->set('telepon', '0755-98765')
            ->set('alamat', 'Padang Aro, Solok Selatan')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('isModalOpen', false);

        $this->assertDatabaseHas('opds', [
            'nama' => $namaOpd,
            'singkatan' => 'Distanbun',
            'email' => 'pertanian@solokselatankab.go.id',
            'telepon' => '0755-98765',
            'alamat' => 'Padang Aro, Solok Selatan',
        ]);
    }

    /**
     * Test OPD creation validation requires nama.
     */
    public function test_cannot_create_opd_without_nama(): void
    {
        Livewire::actingAs($this->superAdmin)
            ->test(OpdIndex::class)
            ->call('create')
            ->set('nama', '')
            ->call('save')
            ->assertHasErrors(['nama' => 'required']);
    }

    /**
     * Test updating an existing OPD.
     */
    public function test_can_edit_opd(): void
    {
        $opd = Opd::create([
            'nama' => 'Dinas Pendidikan Lama',
            'alamat' => 'Alamat Lama',
            'telepon' => '0755-11111',
            'email' => 'lama@solokselatankab.go.id',
        ]);

        Livewire::actingAs($this->superAdmin)
            ->test(OpdIndex::class)
            ->call('edit', $opd->id)
            ->assertSet('opdIdBeingEdited', $opd->id)
            ->assertSet('nama', 'Dinas Pendidikan Lama')
            ->set('nama', 'Dinas Pendidikan dan Kebudayaan')
            ->set('telepon', '0755-22222')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('isModalOpen', false);

        $this->assertDatabaseHas('opds', [
            'id' => $opd->id,
            'nama' => 'Dinas Pendidikan dan Kebudayaan',
            'telepon' => '0755-22222',
        ]);
    }

    /**
     * Test deleting an OPD.
     */
    public function test_can_delete_opd(): void
    {
        $opd = Opd::create([
            'nama' => 'Dinas Akan Dihapus '.uniqid(),
            'alamat' => 'Alamat Dihapus',
        ]);

        Livewire::actingAs($this->superAdmin)
            ->test(OpdIndex::class)
            ->call('confirmDelete', $opd->id)
            ->assertSet('isDeleteModalOpen', true)
            ->assertSet('opdIdBeingDeleted', $opd->id)
            ->call('delete')
            ->assertSet('isDeleteModalOpen', false);

        $this->assertDatabaseMissing('opds', [
            'id' => $opd->id,
        ]);
    }

    /**
     * Test searching OPD.
     */
    public function test_can_search_opd(): void
    {
        $targetOpd = Opd::create([
            'nama' => 'Badan Penanggulangan Bencana Daerah '.uniqid(),
            'email' => 'bpbd@solokselatankab.go.id',
        ]);

        Livewire::actingAs($this->superAdmin)
            ->test(OpdIndex::class)
            ->set('search', 'Penanggulangan Bencana')
            ->assertSee($targetOpd->nama);
    }
}

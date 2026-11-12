<?php

namespace Database\Seeders;

use App\Models\Opd;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (app()->isProduction()) {
            throw new \RuntimeException('UserSeeder dengan kredensial default dilarang dijalankan pada environment produksi.');
        }

        $roleSuperAdmin = Role::where('name', 'Super Admin')->first();
        $roleAdmin = Role::where('name', 'Admin')->first();
        $rolePetugas = Role::where('name', 'Petugas')->first();
        $roleOpd = Role::where('name', 'OPD')->first();
        $roleKabid = Role::where('name', 'Kepala Bidang')->first();
        $roleKadis = Role::where('name', 'Kepala Dinas')->first();
        $rolePemohon = Role::where('name', 'Pemohon')->first();

        // Cari OPD Dinas Pekerjaan Umum untuk penugasan akun role OPD
        $opdPu = Opd::where('nama', 'like', '%Pekerjaan Umum%')->first() ?? Opd::first();

        // Bersihkan data user lama agar tepat 1 user per role
        User::query()->delete();

        // 1. Super Admin
        if ($roleSuperAdmin) {
            User::create([
                'role_id' => $roleSuperAdmin->id,
                'opd_id' => null,
                'name' => 'Super Administrator DPMPTSP',
                'email' => 'superadmin@sipandu.go.id',
                'phone' => '081234567890',
                'password' => Hash::make('password'),
                'nik' => '1303000000000001',
                'alamat' => 'Komplek Perkantoran Pemkab Solok Selatan, Padang Aro',
                'is_active' => true,
            ]);
        }

        // 2. Admin
        if ($roleAdmin) {
            User::create([
                'role_id' => $roleAdmin->id,
                'opd_id' => null,
                'name' => 'Admin Layanan DPMPTSP',
                'email' => 'admin@sipandu.go.id',
                'phone' => '081234567891',
                'password' => Hash::make('password'),
                'nik' => '1303000000000002',
                'alamat' => 'Komplek Perkantoran Pemkab Solok Selatan, Padang Aro',
                'is_active' => true,
            ]);
        }

        // 3. Petugas (Jika role ada)
        if ($rolePetugas) {
            User::create([
                'role_id' => $rolePetugas->id,
                'opd_id' => null,
                'name' => 'Petugas Front Office DPMPTSP',
                'email' => 'petugas@sipandu.go.id',
                'phone' => '081234567892',
                'password' => Hash::make('password'),
                'nik' => '1303000000000003',
                'alamat' => 'Muara Labuh, Solok Selatan',
                'is_active' => true,
            ]);
        }

        // 4. OPD (Wajib terhubung ke instansi OPD)
        if ($roleOpd) {
            User::create([
                'role_id' => $roleOpd->id,
                'opd_id' => $opdPu?->id,
                'name' => 'Tim Teknis Dinas PU',
                'email' => 'opd@sipandu.go.id',
                'phone' => '081234567893',
                'password' => Hash::make('password'),
                'nik' => '1303000000000004',
                'alamat' => 'Komplek Perkantoran Pemkab Solok Selatan, Padang Aro',
                'is_active' => true,
            ]);
        }

        // 5. Kepala Bidang (Jika role ada)
        if ($roleKabid) {
            User::create([
                'role_id' => $roleKabid->id,
                'opd_id' => null,
                'name' => 'Kepala Bidang Pelayanan Perizinan',
                'email' => 'kabid@sipandu.go.id',
                'phone' => '081234567894',
                'password' => Hash::make('password'),
                'nik' => '1303000000000005',
                'alamat' => 'Komplek Perkantoran Pemkab Solok Selatan, Padang Aro',
                'is_active' => true,
            ]);
        }

        // 6. Kepala Dinas
        if ($roleKadis) {
            User::create([
                'role_id' => $roleKadis->id,
                'opd_id' => null,
                'name' => 'Kepala Dinas DPMPTSP',
                'email' => 'kadis@sipandu.go.id',
                'phone' => '081234567895',
                'password' => Hash::make('password'),
                'nik' => '1303000000000006',
                'alamat' => 'Komplek Perkantoran Pemkab Solok Selatan, Padang Aro',
                'is_active' => true,
            ]);
        }

        // 7. Pemohon
        if ($rolePemohon) {
            User::create([
                'role_id' => $rolePemohon->id,
                'opd_id' => null,
                'name' => 'Ahmad Fauzi (Pemohon Izin)',
                'email' => 'pemohon@gmail.com',
                'phone' => '081234567896',
                'password' => Hash::make('password'),
                'nik' => '1303010101950001',
                'alamat' => 'Kecamatan Sangir, Kabupaten Solok Selatan',
                'is_active' => true,
            ]);
        }
    }
}

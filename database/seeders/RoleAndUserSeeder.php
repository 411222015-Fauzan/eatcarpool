<?php

namespace Database\Seeders;

use App\Models\Driver;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndUserSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Permissions
        $permissions = [
            'kelola-master-kendaraan',
            'kelola-master-driver',
            'kelola-user',
            'ajukan-peminjaman',
            'approval-atasan',
            'approval-manager',
            'serah-terima-kendaraan',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // 2. Roles
        $roleAdminGA = Role::firstOrCreate(['name' => 'admin_ga']);
        $roleAdminGA->syncPermissions(Permission::all());

        $roleUserDivisi = Role::firstOrCreate(['name' => 'user_divisi']);
        $roleUserDivisi->syncPermissions(['ajukan-peminjaman']);

        $roleAtasan = Role::firstOrCreate(['name' => 'atasan']);
        $roleAtasan->syncPermissions(['approval-atasan', 'ajukan-peminjaman']);

        $roleManager = Role::firstOrCreate(['name' => 'hc_ga_manager']);
        $roleManager->syncPermissions(['approval-manager', 'approval-atasan']);

        $roleKoordinator = Role::firstOrCreate(['name' => 'koordinator']);
        $roleKoordinator->syncPermissions(['serah-terima-kendaraan']);

        // 3. Akun Default (Password semua: Password123!)
        $admin = User::updateOrCreate(
            ['email' => 'admin.ga@eatcarpool.test'],
            [
                'name' => 'Admin General Affairs',
                'nik' => 'GA-001',
                'jabatan' => 'Staff General Affairs',
                'dept_divisi' => 'General Affairs',
                'no_hp' => '081200000001',
                'password' => Hash::make('Password123!'),
            ]
        );
        $admin->syncRoles([$roleAdminGA]);

        $userDivisi = User::updateOrCreate(
            ['email' => 'user.divisi@eatcarpool.test'],
            [
                'name' => 'Budi Santoso',
                'nik' => 'EMP-102',
                'jabatan' => 'Marketing Executive',
                'dept_divisi' => 'Marketing',
                'no_hp' => '081200000002',
                'password' => Hash::make('Password123!'),
            ]
        );
        $userDivisi->syncRoles([$roleUserDivisi]);

        $atasan = User::updateOrCreate(
            ['email' => 'atasan@eatcarpool.test'],
            [
                'name' => 'Siti Aminah',
                'nik' => 'MGR-010',
                'jabatan' => 'Marketing Manager',
                'dept_divisi' => 'Marketing',
                'no_hp' => '081200000003',
                'password' => Hash::make('Password123!'),
            ]
        );
        $atasan->syncRoles([$roleAtasan]);

        $manager = User::updateOrCreate(
            ['email' => 'manager.hcga@eatcarpool.test'],
            [
                'name' => 'Hendra Wijaya',
                'nik' => 'HC-001',
                'jabatan' => 'HC & GA Manager',
                'dept_divisi' => 'HC & GA',
                'no_hp' => '081200000004',
                'password' => Hash::make('Password123!'),
            ]
        );
        $manager->syncRoles([$roleManager]);

        $koordinator = User::updateOrCreate(
            ['email' => 'koordinator@eatcarpool.test'],
            [
                'name' => 'Agus Supriyadi',
                'nik' => 'GA-005',
                'jabatan' => 'Koordinator Kendaraan',
                'dept_divisi' => 'General Affairs',
                'no_hp' => '081200000005',
                'password' => Hash::make('Password123!'),
            ]
        );
        $koordinator->syncRoles([$roleKoordinator]);

        // 4. Contoh Data Awal Kendaraan & Supir
        Vehicle::firstOrCreate(
            ['no_polisi' => 'B 1235 ABC'],
            ['jenis_kendaraan' => 'Toyota Avanza Veloz', 'tipe_nopol' => 'ganjil', 'kapasitas' => 7, 'kilometer_terakhir' => 24500]
        );
        Vehicle::firstOrCreate(
            ['no_polisi' => 'B 2468 DEF'],
            ['jenis_kendaraan' => 'Toyota Kijang Innova Reborn', 'tipe_nopol' => 'genap', 'kapasitas' => 7, 'kilometer_terakhir' => 41200]
        );

        Driver::firstOrCreate(
            ['nama' => 'Pak Slamet'],
            ['no_hp' => '081311112222', 'no_sim' => 'SIM-A-998877', 'status' => 'tersedia']
        );
    }
}

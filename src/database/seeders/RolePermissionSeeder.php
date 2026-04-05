<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Buat permissions
        $permissions = [
            // Absensi
            'input-absensi',
            'edit-absensi',
            'lock-absensi',
            'view-absensi',
            // Laporan
            'view-laporan',
            'export-laporan',
            // Master data
            'manage-siswa',
            'manage-kelas',
            'manage-guru',
            'manage-mapel',
            // Sistem
            'manage-users',
            'manage-konfigurasi',
            'view-audit-log',
            // BK
            'view-bk-dashboard',
            'input-konseling',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Buat roles dan assign permissions
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin']);
        $superAdmin->syncPermissions(Permission::all());

        $kepalaSekolah = Role::firstOrCreate(['name' => 'kepala_sekolah']);
        $kepalaSekolah->syncPermissions([
            'view-absensi',
            'view-laporan',
            'export-laporan'
        ]);

        $guruBK = Role::firstOrCreate(['name' => 'guru_bk']);
        $guruBK->syncPermissions([
            'view-absensi',
            'view-laporan',
            'export-laporan',
            'view-bk-dashboard',
            'input-konseling'
        ]);

        $waliKelas = Role::firstOrCreate(['name' => 'wali_kelas']);
        $waliKelas->syncPermissions([
            'input-absensi',
            'edit-absensi',
            'lock-absensi',
            'view-absensi',
            'view-laporan',
            'export-laporan'
        ]);

        $guruMapel = Role::firstOrCreate(['name' => 'guru_mapel']);
        $guruMapel->syncPermissions([
            'input-absensi',
            'view-absensi'
        ]);

        $siswa = Role::firstOrCreate(['name' => 'siswa']);
        $siswa->syncPermissions([
            'view-absensi'
        ]);

        // Assign super_admin ke user pertama
        $adminUser = User::first();
        if ($adminUser) {
            $adminUser->assignRole('super_admin');
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // Buat permissions
        $permissions = [
            'Kurikulum',
            'Mata Kuliah',
            'Kelas Perkuliahan',
            'Aktivitas Kuliah',
            'Aktivitas Mahasiswa',
            'Universitas',
            'Fakultas',
            'Prodi',
            'Fakultas',
            'Mahasiswa',
            'Dosen',
            'Manage User',
            'Manage Role',
            'Manage Permission',
            'Manage Feeder',
            'Referensi',
            'Liputan',
            'Sarpras',
            'Department',
            'Jabatan',
            'Komponen Gaji',
            'PayrollPeriod',
            'Employee',
            'EmployeeSalaryDetail',
            'PayrollComponentHistory',
            'surat.manage-jenis',
            'mahasiswa.master',
            'mahasiswa.dosen',
            'mahasiswa.prodi',

        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Buat role super admin
        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin']);
        $superAdmin->givePermissionTo(Permission::all()); // semua permission

        // Buat role user biasa (hanya bisa view)
        // $user = Role::firstOrCreate(['name' => 'user']);
        // $user->givePermissionTo(['view']);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // 1. RESET CACHE (Sesuai panduan Spatie)
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 2. DEFINISI MODUL BERDASARKAN ENTITAS KAMPUS
        $modules = [
            // Akademik
            'Kurikulum',
            'Mata-Kuliah',
            'Kelas-Perkuliahan',
            'Aktivitas-Kuliah',
            'Aktivitas-Mahasiswa',
            // Organisasi
            'Universitas',
            'Fakultas',
            'Prodi',
            'Department',
            // Sumber Daya Manusia & Payroll
            'Mahasiswa',
            'Dosen',
            'Employee',
            'Jabatan',
            'Komponen-Gaji',
            'Payroll-Period',
            // Sarana & Umum
            'Sarpras',
            'Referensi',
            'Liputan',
            'Library',
            'Surat'
        ];

        $actions = ['view', 'create', 'edit', 'delete', 'report'];

        // 3. GENERATE PERMISSION (MODUL.AKSI)
        foreach ($modules as $module) {
            foreach ($actions as $action) {
                Permission::firstOrCreate([
                    'name' => strtolower($module) . '.' . $action,
                    'guard_name' => 'web'
                ]);
            }
        }

        // 4. PERMISSION KHUSUS (ADMINISTRATIF & UNIT)
        $customPermissions = [
            'manage.user',
            'manage.role',
            'manage.permission',
            'manage.feeder',
            'profile.edit-self',
            'audit.internal',
            'akreditasi.manage',
            'hibah.manage',
            'publikasi.verify',
            'sinta.sync',
            'tagihan.manage',
            'pembayaran.verify',
            'inventaris.track',
            'ruangan.approve',
            'sirkulasi.buku',
            'denda.manage',
            'tracer.study',
            'alumni.verify'
        ];

        foreach ($customPermissions as $cp) {
            Permission::firstOrCreate([
                'name' => $cp,
                'guard_name' => 'web'
            ]);
        }

        // 5. PEMBUATAN ROLE & PEMBAGIAN HAK AKSES

        // --- SUPER ADMIN ---
        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $superAdmin->syncPermissions(Permission::all());

        // --- REKTOR / PIMPINAN ---
        $rektor = Role::firstOrCreate(['name' => 'Rektor', 'guard_name' => 'web']);
        $reportPermissions = Permission::where('name', 'like', '%.report')->pluck('name')->toArray();
        $rektor->syncPermissions(array_merge($reportPermissions, [
            'universitas.view',
            'fakultas.view',
            'prodi.view',
            'liputan.view',
            'liputan.create'
        ]));

        // --- YAYASAN ---
        $yayasan = Role::firstOrCreate(['name' => 'Yayasan', 'guard_name' => 'web']);
        $yayasan->syncPermissions([
            'universitas.view',
            'fakultas.view',
            'prodi.view',
            'employee.view',
            'komponen-gaji.view',
            'payroll-period.view'
        ]);

        // --- DOSEN ---
        $dosen = Role::firstOrCreate(['name' => 'Dosen', 'guard_name' => 'web']);
        $dosen->syncPermissions([
            'aktivitas-kuliah.view',
            'aktivitas-kuliah.create',
            'mahasiswa.view',
            'profile.edit-self'
        ]);

        // --- MAHASISWA ---
        $mhs = Role::firstOrCreate(['name' => 'Mahasiswa', 'guard_name' => 'web']);
        $mhs->syncPermissions([
            'aktivitas-mahasiswa.view',
            'kurikulum.view',
            'profile.edit-self'
        ]);

        // --- ROLE DEFAULT ---
        Role::firstOrCreate(['name' => 'Camaba', 'guard_name' => 'web'])->givePermissionTo('profile.edit-self');
        Role::firstOrCreate(['name' => 'Pelamar', 'guard_name' => 'web'])->givePermissionTo('profile.edit-self');
        Role::firstOrCreate(['name' => 'Rekruter', 'guard_name' => 'web'])->syncPermissions([
            'employee.view',
            'profile.edit-self'
        ]);
    }
}

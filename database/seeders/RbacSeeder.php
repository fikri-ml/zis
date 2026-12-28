<?php

namespace Database\Seeders;

use App\Models\Action;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class RbacSeeder extends Seeder
{
    /**
     * Seed actions, menus, permissions, and roles.
     */
    public function run(): void
    {
        // 1. Master Actions
        $actions = [
            ['code' => 'view',     'label' => 'Lihat Data / Menu', 'description' => 'Melihat list & detail data'],
            ['code' => 'create',   'label' => 'Tambah Data Baru', 'description' => 'Membuat data baru'],
            ['code' => 'edit',     'label' => 'Ubah Data', 'description' => 'Memperbarui data yang ada'],
            ['code' => 'delete',   'label' => 'Hapus Data', 'description' => 'Menghapus data'],
            ['code' => 'export',   'label' => 'Export Data (Excel/PDF)', 'description' => 'Mengeksport data'],
            ['code' => 'print',    'label' => 'Cetak Dokumen', 'description' => 'Mencetak dokumen / kwitansi'],
            ['code' => 'verify',   'label' => 'Verifikasi Donasi', 'description' => 'Memverifikasi bukti transfer donasi'],
            ['code' => 'disburse', 'label' => 'Pencairan Dana', 'description' => 'Menyetujui / mencairkan dana program'],
            ['code' => 'refund',   'label' => 'Pengembalian Dana', 'description' => 'Mengembalikan dana (refund)'],
            ['code' => 'approve',  'label' => 'Persetujuan / Approval', 'description' => 'Memberikan persetujuan umum'],
        ];

        foreach ($actions as $act) {
            Action::updateOrCreate(['code' => $act['code']], $act);
        }

        // 2. Seed Menus via MenuSeeder
        $this->call(MenuSeeder::class);

        // 3. Default Protected Roles
        $superadminRole = Role::updateOrCreate(
            ['slug' => 'superadmin'],
            [
                'name' => 'Superadmin',
                'description' => 'Akses tertinggi sistem dengan bypass otorisasi penuh.',
                'is_superadmin' => true,
                'is_default' => true,
            ]
        );

        $adminRole = Role::updateOrCreate(
            ['slug' => 'admin'],
            [
                'name' => 'Admin',
                'description' => 'Administrator organisasi yang mengelola operasional harian.',
                'is_superadmin' => false,
                'is_default' => true,
            ]
        );

        // Assign all permissions to Admin Role by default
        $allPermissions = Permission::pluck('id');
        $adminRole->permissions()->sync($allPermissions);

        // Assign users to roles
        $superadminUser = User::where('email', 'superadmin@opendonasi.id')->first();
        if ($superadminUser) {
            $superadminUser->roles()->sync([$superadminRole->id]);
        }

        $adminUser = User::where('email', 'admin@opendonasi.id')->first();
        if ($adminUser) {
            $adminUser->roles()->sync([$adminRole->id]);
        }
    }
}

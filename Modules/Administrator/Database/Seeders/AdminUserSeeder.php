<?php

namespace Modules\Administrator\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'superadmin@opendonasi.id'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role' => 'Superadmin',
                'phone' => '+6281234567890',
                'status' => 'Active',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@opendonasi.id'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'Admin',
                'phone' => '+6281987654321',
                'status' => 'Active',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'finance@opendonasi.id'],
            [
                'name' => 'Siti Finance',
                'password' => Hash::make('password'),
                'role' => 'Finance',
                'phone' => '+6282111223344',
                'status' => 'Active',
                'email_verified_at' => now(),
            ]
        );
    }
}

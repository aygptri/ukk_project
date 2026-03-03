<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@alat.test'],
            [
                'name' => 'Admin',
                'password' => bcrypt('password'),
            ]
        );
        $admin->assignRole('admin');

        $petugas = User::firstOrCreate(
            ['email' => 'petugas@alat.test'],
            [
                'name' => 'Petugas',
                'password' => bcrypt('password'),
            ]
        );
        $petugas->assignRole('petugas');

                $superadmin = User::firstOrCreate(
            ['email' => 'admin@alattest'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('12345678'),
                'is_protected' => true,
            ]
        );

        $superadmin->assignRole('superadmin');

    }
}


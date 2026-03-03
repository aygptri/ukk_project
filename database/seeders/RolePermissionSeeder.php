<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'user.create','user.read','user.update','user.delete',
            'alat.create','alat.read','alat.update','alat.delete',
            'kategori.create','kategori.read','kategori.update','kategori.delete',
            'peminjaman.create','peminjaman.read','peminjaman.update','peminjaman.delete',
            'pengembalian.create','pengembalian.read','pengembalian.update','pengembalian.delete',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        Role::firstOrCreate(['name' => 'admin']);
        $petugas  = Role::firstOrCreate(['name' => 'petugas']);
        $peminjam = Role::firstOrCreate(['name' => 'peminjam']);

        $petugas->givePermissionTo([
            'alat.read','alat.update',
            'kategori.read',
            'peminjaman.read','peminjaman.update',
            'pengembalian.read','pengembalian.update',
        ]);

        $peminjam->givePermissionTo([
            'alat.read',
            'peminjaman.create','peminjaman.read',
            'pengembalian.read',
        ]);
    }
}


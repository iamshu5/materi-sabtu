<?php

namespace Database\Seeders;

use App\Models\Cabang;
use App\Models\Produk;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $cabangJakarta = Cabang::updateOrCreate(['nama' => 'Cabang Jakarta'], [
            'alamat' => 'Jl. Sudirman No. 1, Jakarta',
            'telepon' => '021-1234567',
        ]);

        $cabangBandung = Cabang::updateOrCreate(['nama' => 'Cabang Bandung'], [
            'alamat' => 'Jl. Asia Afrika No. 10, Bandung',
            'telepon' => '022-7654321',
        ]);

        $roleAdmin = Role::where('name', 'admin')->first();
        $roleManager = Role::where('name', 'manager_cabang')->first();
        $roleStaff = Role::where('name', 'staff')->first();

        User::updateOrCreate(['email' => 'admin@example.com'], [
            'name' => 'Super Admin',
            'password' => Hash::make('password'),
            'role_id' => $roleAdmin->id,
            'cabang_id' => null,
        ]);

        User::updateOrCreate(['email' => 'manager.jakarta@example.com'], [
            'name' => 'Manager Jakarta',
            'password' => Hash::make('password'),
            'role_id' => $roleManager->id,
            'cabang_id' => $cabangJakarta->id,
        ]);

        User::updateOrCreate(['email' => 'staff.jakarta@example.com'], [
            'name' => 'Staff Jakarta',
            'password' => Hash::make('password'),
            'role_id' => $roleStaff->id,
            'cabang_id' => $cabangJakarta->id,
        ]);

        User::updateOrCreate(['email' => 'manager.bandung@example.com'], [
            'name' => 'Manager Bandung',
            'password' => Hash::make('password'),
            'role_id' => $roleManager->id,
            'cabang_id' => $cabangBandung->id,
        ]);

        Produk::updateOrCreate(['kode' => 'JKT-001'], [
            'nama' => 'Laptop Asus A14',
            'stok' => 15,
            'harga' => 8500000,
            'cabang_id' => $cabangJakarta->id,
        ]);

        Produk::updateOrCreate(['kode' => 'JKT-002'], [
            'nama' => 'Mouse Wireless Logitech',
            'stok' => 40,
            'harga' => 150000,
            'cabang_id' => $cabangJakarta->id,
        ]);

        Produk::updateOrCreate(['kode' => 'BDG-001'], [
            'nama' => 'Keyboard Mechanical',
            'stok' => 20,
            'harga' => 450000,
            'cabang_id' => $cabangBandung->id,
        ]);
    }
}

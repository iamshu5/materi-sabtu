<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'produk.view' => 'Lihat Produk',
            'produk.create' => 'Tambah Produk',
            'produk.update' => 'Ubah Produk',
            'produk.delete' => 'Hapus Produk',
            'cabang.manage' => 'Kelola Cabang',
            'user.manage' => 'Kelola User',
            'log.view' => 'Lihat Activity Log',
        ];

        foreach ($permissions as $name => $label) {
            Permission::updateOrCreate(['name' => $name], ['label' => $label]);
        }

        $admin = Role::updateOrCreate(['name' => 'admin'], ['label' => 'Administrator']);
        $admin->permissions()->sync(Permission::all());

        $manager = Role::updateOrCreate(['name' => 'manager_cabang'], ['label' => 'Manager Cabang']);
        $manager->permissions()->sync(Permission::whereIn('name', ['produk.view', 'produk.create', 'produk.update', 'produk.delete'])->pluck('id'));

        $staff = Role::updateOrCreate(['name' => 'staff'], ['label' => 'Staff']);
        $staff->permissions()->sync(Permission::whereIn('name', ['produk.view', 'produk.create'])->pluck('id'));
    }
}

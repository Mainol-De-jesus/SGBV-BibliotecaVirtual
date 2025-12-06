<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesPermisosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
      public function run(): void
    {
        // Reset cache de permisos
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Permisos
        Permission::create(['name' => 'ver usuarios']);
        Permission::create(['name' => 'crear usuarios']);
        Permission::create(['name' => 'editar usuarios']);
        Permission::create(['name' => 'eliminar usuarios']);

        Permission::create(['name' => 'ver recursos']);
        Permission::create(['name' => 'crear recursos']);
        Permission::create(['name' => 'editar recursos']);
        Permission::create(['name' => 'eliminar recursos']);

        // Roles
        $admin = Role::create(['name' => 'Administrador']);
        $docente = Role::create(['name' => 'Docente']);
        $estudiante = Role::create(['name' => 'Estudiante']);

        // Asignar permisos a roles
        $admin->givePermissionTo(Permission::all());

        $docente->givePermissionTo([
            'ver recursos',
        ]);

        $estudiante->givePermissionTo([
            'ver recursos',
        ]);
    }
}

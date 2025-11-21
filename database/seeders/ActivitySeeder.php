<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class ActivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Limpiar caché de permisos
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Permisos para el módulo de actividades
        $permissions = [
            'view all activities',
            'view activities',       // Ver listado de actividades
            'create activities',     // Crear nuevas actividades
            'edit activities',       // Editar actividades existentes
            'delete activities',     // Eliminar actividades
            'manage activities',     // Permiso global para gestión completa
            'approve activities',    // Aprobar actividades
            'report activities',     // Generar reportes de actividades
            'assign permission',
        ];

        // Crear permisos
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }



        $adminRole = Role::firstOrCreate(['name' => 'super-admin']);
        $adminRole->syncPermissions(Permission::all());

        $managerRole = Role::firstOrCreate(['name' => 'manager']);
        $managerRole->givePermissionTo([

            'view all activities',
            'view activities',
            'edit activities',
            'report activities',
            'assign permission',
            'approve activities',
        ]);

        $userRole = Role::firstOrCreate(['name' => 'servant']);
        $userRole->givePermissionTo([
            'view activities',
            'create activities',
            'delete activities'
            
        ]);
    }
}

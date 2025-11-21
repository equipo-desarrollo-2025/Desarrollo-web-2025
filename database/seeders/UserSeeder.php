<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{

    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Permisos básicos de usuarios
        $permissions = [
            'view users',       // Ver lista de usuarios
            'create users',     // Crear usuarios
            'edit users',       // Editar usuarios
            'delete users',     // Eliminar usuarios
            'manage roles',     // Gestionar roles
            'assign roles',     // Asignar roles a usuarios
            'view permissions', // Ver permisos
            'sync permissions'  // Sincronizar permisos
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }


        $adminRole = User::firstOrCreate([
            'email' => 'admin@admin.com'
        ], [
            'name' => 'Admin',
            'password' => bcrypt('password'),
        ]);
        
        
        // Opcional: Crear rol admin y asignar todos los permisos
        $adminRole = Role::firstOrCreate(['name' => 'super-admin']);
        // $permissionsadmin = Permission::query()->pluck('name');
        $adminRole->syncPermissions(Permission::all());



       $manager = User::firstOrCreate([
            'email' => 'manager@admin.com'
        ], [
            'name' => 'manager',
            'password' => bcrypt('password'),
        ]);  
        
        // Opcional: Crear rol admin y asignar todos los permisos
        $managerRole = Role::updateOrCreate(['name' => 'manager']);
        $managerRole->givePermissionTo([
            'view users',       // Ver lista de usuarios
            'create users',     // Crear usuarios
            'edit users',       // Editar usuarios
            'delete users',
        ]);
        // 5. Asignar rol al USUARIO (no al rol)
        $manager->assignRole('manager');  // Aquí está el cambio clave

}
}
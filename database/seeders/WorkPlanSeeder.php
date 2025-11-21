<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class WorkPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
  
        // Permisos básicos de WorkPlan
        $permissions = [
            // CRUD Básico
            'view all work_plans',        // Ver listado
            'view work_plans',
            'create work_plans',        // Crear nuevos
            'edit work_plans',          // Editar existentes
            'delete work_plans',        // Eliminar
            'publish work_plans',       // Publicar/despublicar
            'approve work_plans',       // Aprobar/rechazar

            // Permisos avanzados
            'assign work_plans',        // Asignar a usuarios/equipos
            'track work_plan_progress', // Seguimiento de progreso
            'export work_plans',        // Exportar a PDF/Excel
            'archive work_plans',       // Archivar históricos
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Asignación automática a roles (opcional)
        $adminRole = Role::firstOrCreate(['name' => 'super-admin']);
        $adminRole->syncPermissions(Permission::all());

        $managerRole = Role::firstOrCreate(['name' => 'manager']);
        $managerRole->givePermissionTo([
            'view all work_plans',
            'create work_plans',
            'edit work_plans',
            'assign work_plans',
            'track work_plan_progress',
            'publish work_plans',
        ]);

        $userRole = Role::firstOrCreate(['name' => 'servant']);
        $userRole->givePermissionTo([
            'view work_plans',
            'track work_plan_progress'
        ]);
    }
}

<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Dependency;
use App\Models\DependencyUser;
use App\Models\Rol;
use App\Models\User;
use App\Models\WorkPlan;

use Spatie\Permission\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Spatie\Permission\Models\Permission;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {


        // Limpiar tabla primero (opcional)
        // Dependency::truncate();

     //1. Rectoría (nivel superior)
          $rectoria = Dependency::create([
            'name' => 'Rectoría',
            'description' => 'Máxima autoridad académica de la institución',
        ]);

        // 2. Regionalización (depende de Rectoría)
        $regionalizacion = Dependency::create([
            'name' => 'Regionalización',
            'description' => 'Coordinación de sedes regionales',
        
        ]);

        // Subdependencias de Regionalización
        Dependency::create([
            'name' => 'Asesor de evaluación',
            'description' => 'Responsable de procesos evaluativos institucionales',
        ]);

        Dependency::create([
            'name' => 'Asesor de autorregulación',
            'description' => 'Responsable de procesos de autoevaluación y calidad',
        ]);

        // 3. Dirección de Sede (depende de Rectoría)
        $direccionSede = Dependency::create([
            'name' => 'Dirección de Sede',
            'description' => 'Administración de la sede principal',
        ]);

        // 4. Coordinación Académica (depende de Dirección de Sede)
        $coordinacionAcademica = Dependency::create([
            'name' => 'Coordinación Académica',
            'description' => 'Gestión y administración de programas académicos',
        ]);

        // Subdependencias académicas
        $subdependenciasAcademicas = [
            'Coordinación de programas académicos' => 'Administración y seguimiento de programas de estudio',
            'Aseguramiento de la calidad' => 'Garantía de calidad educativa y acreditaciones',
            'Centro de lenguas - ONI' => 'Enseñanza de lenguas extranjeras y programas internacionales',
            'Planeación - SIG' => 'Sistema institucional de gestión y planeación estratégica',
            'Sistemas Laboratorios' => 'Gestión y mantenimiento de laboratorios tecnológicos',
            'BSU' => 'Biblioteca y servicios universitarios',
            'Recursos Hídricos' => 'Gestión de recursos hidráulicos e infraestructura',
            'Talento Humano' => 'Gestión del personal y desarrollo organizacional',
            'Comunicaciones' => 'Medios institucionales y comunicación organizacional',
        ];


        foreach ($subdependenciasAcademicas as $nombre => $descripcion) {
            Dependency::create([
                'name' => $nombre,
                'description' => $descripcion,
            ]);
        }

        // 5. Coordinación de Investigación y Extensión (depende de Dirección de Sede)
        $investigacionExtension = Dependency::create([
            'name' => 'Coordinación de Investigación y Extensión',
            'description' => 'Gestión de proyectos de investigación y vinculación con la sociedad',
        ]);

        // Subdependencias de investigación
        $subdependenciasInvestigacion = [
            'Graduados' => 'Seguimiento a egresados y bolsa de trabajo',
            'Prácticas - convenios' => 'Gestión de prácticas profesionales y convenios institucionales',
            'Emprendimiento Voluntariado' => 'Programas de emprendimiento y responsabilidad social',
        ];

        foreach ($subdependenciasInvestigacion as $nombre => $descripcion) {
            Dependency::create([
                'name' => $nombre,
                'description' => $descripcion,
            ]);
        }
    

      
       $this->call([
            UserSeeder::class,
        ]);

        $this->call([
            WorkPlanSeeder::class,
        ]);


        $this->call([
            ActivitySeeder::class,
        ]);

        $admin = User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('password'),
                'email_verified_at' => now()
            ]
        );
        $admin->assignRole('super-admin');


          $manager = User::firstOrCreate(
            ['email' => 'manager@admin.com'  ], 
            [
            'name' => 'manager',
            'password' => bcrypt('password'),
             'email_verified_at' => now()
        
            ]
        ); 
        $manager->assignRole('manager');

      // User::factory(2)->create();

      /*  $manager = User::factory()->create([
            'name' => 'victor',
            'email' => 'victor@example.com',
            'password' => bcrypt('password'),
       ]);
        $manager->assignRole('manager');*/
       // DependencyUser::factory(5)->create();
       // WorkPlan::factory(5)->create();
       // Activity::factory(5)->create();
    }
}

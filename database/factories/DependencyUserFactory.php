<?php

namespace Database\Factories;

use App\Models\Dependency;
use App\Models\Rol;
use App\Models\role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DependencyUser>
 */
class DependencyUserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'dependency_id' => Dependency::all()->Random()->id,
            'user_id' =>  User::all()->Random()->id,
            'es_actual' => true,
            'fecha_asignacion' => now(),
        ];
    }
}

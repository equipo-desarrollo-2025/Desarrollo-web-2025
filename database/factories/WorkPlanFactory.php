<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\work_plan>
 */
class WorkPlanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'dependency_id' => \App\Models\Dependency::factory(),
            'year' => $this->faker->numberBetween(2020, 2025),
            'status' => $this->faker->randomElement(['process', 'pending']),
            'quarter' => $this->faker->randomElement(['I', 'II','III']),
            'created_by' => \App\Models\User::factory(),
            'reviewed_by' => $this->faker->optional()->passthrough(\App\Models\User::factory()),
            'is_finished' => false, 
        ];
    }
}

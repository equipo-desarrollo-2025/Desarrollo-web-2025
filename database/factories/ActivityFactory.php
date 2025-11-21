<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Activity>
 */
class ActivityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        return [
            'work_plan_id' => \App\Models\WorkPlan::all()->random()->id,
            'activity_number' => $this->faker->unique()->numberBetween(1, 100),
            'task' => $this->faker->sentence(20),
            'indicator' => $this->faker->optional(0.8)->sentence(4), // 80% chance of having value
            'goal' => $this->faker->optional(0.7)->sentence(3), // 70% chance of having value
            'pa_articulation' => $this->faker->boolean(30), // 30% chance of being true
            'pmpa_articulation' => $this->faker->boolean(20), // 20% chance
            'pma_articulation' => $this->faker->boolean(25), // 25% chance
            'lc_articulation' => $this->faker->boolean(15), // 15% chance
            'other_articulation' => $this->faker->boolean(10), // 10% chance
            'articulation_description' => $this->faker->sentence(12),
            'stakeholders' => implode(', ', $this->faker->words(3)),
            'resources' => $this->faker->sentence(20),
            'start_date' => $this->faker->dateTimeBetween('now', '+1 year')->format('Y-m-d'),
            'estimated_date' => $this->faker->dateTimeBetween('now', '+1 year')->format('Y-m-d'),
            'completion_date' => $this->faker->dateTimeBetween('now', '+2 years')->format('Y-m-d'),
            'evidence' => 'evidence_' . $this->faker->randomNumber(3) . '.' . $this->faker->fileExtension(),
            'status' => $this->faker->randomElement(['DRAFT', 'UNDER_REVIEW', 'APPROVED', 'REJECTED']),
        ];
    }
}
<?php

namespace Database\Factories;

use App\Models\DrugType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DrugType>
 */
class DrugTypeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Paracetamol', 'Amoxicillin', 'Ibuprofen']).' '.fake()->unique()->bothify('###'),
            'generic_name' => fake()->word(),
            'dosage_form' => fake()->randomElement(['tablet', 'capsule', 'syrup', 'injection']),
            'strength' => fake()->randomElement(['250mg', '500mg', '5ml', '1g']),
            'description' => fake()->sentence(),
            'status' => 'active',
            'created_by' => null,
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Organization>
 */
class OrganizationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'type' => fake()->randomElement(['manufacturer', 'pharmacy']),
            'address' => fake()->address(),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->unique()->companyEmail(),
            'status' => 'approved',
        ];
    }

    public function regulator(): static
    {
        return $this->state(fn () => ['type' => 'regulator', 'status' => 'approved']);
    }

    public function manufacturer(): static
    {
        return $this->state(fn () => ['type' => 'manufacturer', 'status' => 'approved']);
    }

    public function pharmacy(): static
    {
        return $this->state(fn () => ['type' => 'pharmacy', 'status' => 'approved']);
    }
}

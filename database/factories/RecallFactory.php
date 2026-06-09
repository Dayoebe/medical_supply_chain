<?php

namespace Database\Factories;

use App\Models\Batch;
use App\Models\Recall;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Recall>
 */
class RecallFactory extends Factory
{
    public function definition(): array
    {
        return [
            'medicine_unit_id' => null,
            'batch_id' => Batch::factory(),
            'recalled_by' => User::factory(),
            'reason' => fake()->sentence(),
            'status' => 'active',
            'event_hash' => hash('sha256', fake()->uuid()),
        ];
    }
}

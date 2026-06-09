<?php

namespace Database\Factories;

use App\Models\Batch;
use App\Models\DrugType;
use App\Models\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Batch>
 */
class BatchFactory extends Factory
{
    public function definition(): array
    {
        return [
            'drug_type_id' => DrugType::factory(),
            'manufacturer_id' => Organization::factory()->manufacturer(),
            'batch_number' => 'BATCH-'.fake()->unique()->numerify('######'),
            'manufacture_date' => now()->subMonth()->toDateString(),
            'expiry_date' => now()->addYear()->toDateString(),
            'quantity' => 10,
            'status' => 'created',
            'event_hash' => hash('sha256', fake()->uuid()),
        ];
    }
}

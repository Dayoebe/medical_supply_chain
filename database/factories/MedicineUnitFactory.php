<?php

namespace Database\Factories;

use App\Models\Batch;
use App\Models\DrugType;
use App\Models\MedicineUnit;
use App\Models\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<MedicineUnit>
 */
class MedicineUnitFactory extends Factory
{
    public function definition(): array
    {
        $manufacturer = Organization::factory()->manufacturer();

        return [
            'uuid' => (string) Str::uuid(),
            'drug_type_id' => DrugType::factory(),
            'batch_id' => Batch::factory(),
            'manufacturer_id' => $manufacturer,
            'current_owner_id' => $manufacturer,
            'status' => 'created',
            'qr_code_path' => null,
            'sold_to_name' => null,
            'sold_at' => null,
            'event_hash' => hash('sha256', fake()->uuid()),
        ];
    }
}

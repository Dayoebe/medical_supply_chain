<?php

namespace Database\Factories;

use App\Models\MedicineUnit;
use App\Models\Organization;
use App\Models\Transfer;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transfer>
 */
class TransferFactory extends Factory
{
    public function definition(): array
    {
        return [
            'medicine_unit_id' => MedicineUnit::factory(),
            'from_organization_id' => Organization::factory()->manufacturer(),
            'to_organization_id' => Organization::factory()->pharmacy(),
            'recipient_name' => null,
            'initiated_by' => User::factory(),
            'accepted_by' => null,
            'accepted_at' => null,
            'status' => 'pending',
            'event_hash' => hash('sha256', fake()->uuid()),
        ];
    }
}

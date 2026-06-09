<?php

namespace Database\Factories;

use App\Models\MedicineUnit;
use App\Models\Organization;
use App\Models\SuspiciousReport;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SuspiciousReport>
 */
class SuspiciousReportFactory extends Factory
{
    public function definition(): array
    {
        return [
            'medicine_unit_id' => MedicineUnit::factory(),
            'reported_by' => User::factory(),
            'organization_id' => Organization::factory()->pharmacy(),
            'uuid_searched' => null,
            'reason' => fake()->sentence(),
            'status' => 'open',
            'event_hash' => hash('sha256', fake()->uuid()),
        ];
    }
}

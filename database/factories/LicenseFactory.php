<?php

namespace Database\Factories;

use App\Models\DrugType;
use App\Models\License;
use App\Models\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<License>
 */
class LicenseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'organization_id' => Organization::factory()->manufacturer(),
            'drug_type_id' => DrugType::factory(),
            'license_number' => 'LIC-'.fake()->unique()->numerify('######'),
            'license_type' => 'manufacturing',
            'issued_at' => now(),
            'expires_at' => now()->addYear()->toDateString(),
            'status' => 'active',
            'issued_by' => null,
            'event_hash' => hash('sha256', fake()->uuid()),
        ];
    }
}

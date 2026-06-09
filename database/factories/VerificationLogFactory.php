<?php

namespace Database\Factories;

use App\Models\MedicineUnit;
use App\Models\VerificationLog;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<VerificationLog>
 */
class VerificationLogFactory extends Factory
{
    public function definition(): array
    {
        return [
            'medicine_unit_id' => MedicineUnit::factory(),
            'uuid_searched' => (string) Str::uuid(),
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
            'result_status' => 'genuine',
        ];
    }
}

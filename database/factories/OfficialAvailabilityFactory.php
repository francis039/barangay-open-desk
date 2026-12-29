<?php

namespace Database\Factories;

use App\Enums\OfficialAvailabilityStatus;
use App\Models\Official;
use App\Models\OfficialAvailability;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OfficialAvailability>
 */
class OfficialAvailabilityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'official_id' => Official::factory(),
            'status' => OfficialAvailabilityStatus::Available,
            'remarks' => null,
            'expected_return' => null,
        ];
    }
}

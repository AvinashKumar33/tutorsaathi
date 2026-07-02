<?php

namespace Database\Factories;

use App\Enums\TeachingMode;
use App\Enums\UserRole;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentProfile>
 */
class StudentProfileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['role' => UserRole::Student]),
            'parent_name' => $this->faker->name(),
            'preferred_mode' => $this->faker->randomElement(TeachingMode::cases()),
            'area' => $this->faker->streetName(),
            'latitude' => $this->faker->latitude(18, 28),
            'longitude' => $this->faker->longitude(72, 88),
        ];
    }
}

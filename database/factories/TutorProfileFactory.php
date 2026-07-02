<?php

namespace Database\Factories;

use App\Enums\FeeType;
use App\Enums\TeachingMode;
use App\Enums\TutorStatus;
use App\Enums\UserRole;
use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TutorProfile>
 */
class TutorProfileFactory extends Factory
{
    public function definition(): array
    {
        $feeMin = $this->faker->numberBetween(300, 800);

        return [
            'user_id' => User::factory()->state(['role' => UserRole::Tutor]),
            'headline' => $this->faker->sentence(4),
            'bio' => $this->faker->paragraph(),
            'qualification' => $this->faker->randomElement(['B.Sc', 'M.Sc', 'B.Ed', 'M.A', 'B.Tech']),
            'experience_years' => $this->faker->numberBetween(0, 20),
            'teaching_mode' => $this->faker->randomElement(TeachingMode::cases()),
            'fee_min' => $feeMin,
            'fee_max' => $feeMin + $this->faker->numberBetween(200, 2000),
            'fee_type' => $this->faker->randomElement(FeeType::cases()),
            'availability_text' => 'Weekdays 4pm-8pm',
            'area' => $this->faker->streetName(),
            'latitude' => $this->faker->latitude(18, 28),
            'longitude' => $this->faker->longitude(72, 88),
            'status' => TutorStatus::Pending,
            'is_featured' => false,
        ];
    }

    public function approved(): static
    {
        return $this->state(['status' => TutorStatus::Approved]);
    }

    public function featured(): static
    {
        return $this->state(['status' => TutorStatus::Approved, 'is_featured' => true]);
    }
}

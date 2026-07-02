<?php

namespace Database\Factories;

use App\Enums\RequestStatus;
use App\Enums\TeachingMode;
use App\Enums\UserRole;
use App\Models\TuitionRequest;
use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TuitionRequest>
 */
class TuitionRequestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'student_id' => User::factory()->state(['role' => UserRole::Student]),
            'tutor_profile_id' => TutorProfile::factory(),
            'mode' => $this->faker->randomElement(TeachingMode::cases()),
            'preferred_time' => 'Weekday evenings',
            'student_name' => $this->faker->name(),
            'parent_name' => $this->faker->name(),
            'phone' => $this->faker->numerify('9#########'),
            'email' => $this->faker->safeEmail(),
            'message' => $this->faker->sentence(),
            'status' => RequestStatus::Pending,
            'contact_released' => false,
        ];
    }

    public function released(): static
    {
        return $this->state(fn () => [
            'contact_released' => true,
            'released_at' => now(),
        ]);
    }
}

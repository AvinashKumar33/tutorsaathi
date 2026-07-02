<?php

namespace Database\Factories;

use App\Enums\ComplaintStatus;
use App\Enums\UserRole;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Complaint>
 */
class ComplaintFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['role' => UserRole::Student]),
            'tutor_profile_id' => null,
            'subject' => $this->faker->sentence(4),
            'message' => $this->faker->paragraph(),
            'status' => ComplaintStatus::Open,
        ];
    }
}

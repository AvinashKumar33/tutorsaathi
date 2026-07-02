<?php

namespace Database\Factories;

use App\Enums\RequestStatus;
use App\Enums\ReviewStatus;
use App\Models\Review;
use App\Models\TuitionRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    public function definition(): array
    {
        // Derive the parties from a completed request so FKs stay consistent.
        $request = TuitionRequest::factory()->create(['status' => RequestStatus::Completed]);

        return [
            'tuition_request_id' => $request->id,
            'student_id' => $request->student_id,
            'tutor_profile_id' => $request->tutor_profile_id,
            'rating' => $this->faker->numberBetween(3, 5),
            'comment' => $this->faker->sentence(),
            'status' => ReviewStatus::Pending,
        ];
    }

    public function approved(): static
    {
        return $this->state(['status' => ReviewStatus::Approved]);
    }
}

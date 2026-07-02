<?php

namespace Database\Factories;

use App\Enums\DocumentType;
use App\Enums\TutorStatus;
use App\Models\TutorDocument;
use App\Models\TutorProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TutorDocument>
 */
class TutorDocumentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tutor_profile_id' => TutorProfile::factory(),
            'type' => $this->faker->randomElement(DocumentType::cases()),
            'original_name' => $this->faker->word().'.pdf',
            'path' => 'tutor-documents/'.$this->faker->uuid().'.pdf',
            'mime_type' => 'application/pdf',
            'size' => $this->faker->numberBetween(10_000, 1_000_000),
            'status' => TutorStatus::Pending,
        ];
    }
}

<?php

namespace Tests\Feature;

use App\Models\ClassLevel;
use App\Models\Subject;
use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TutorProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_slug_is_generated_uniquely_from_user_name(): void
    {
        $a = User::factory()->create(['name' => 'Anita Sharma']);
        $b = User::factory()->create(['name' => 'Anita Sharma']);

        $first = TutorProfile::create(['user_id' => $a->id]);
        $second = TutorProfile::create(['user_id' => $b->id]);

        $this->assertSame('anita-sharma', $first->slug);
        $this->assertSame('anita-sharma-2', $second->slug);
    }

    public function test_tutor_can_attach_subjects_and_classes(): void
    {
        $profile = TutorProfile::factory()->create();
        $subjects = collect(['Maths', 'Physics'])->map(fn ($n) => Subject::create(['name' => $n]));
        $classes = collect(['Class 9', 'Class 10', 'Class 11'])
            ->map(fn ($n) => ClassLevel::create(['name' => $n]));

        $profile->subjects()->sync($subjects->pluck('id'));
        $profile->classLevels()->sync($classes->pluck('id'));

        $this->assertCount(2, $profile->subjects);
        $this->assertCount(3, $profile->classLevels);
    }

    public function test_approved_scope_only_returns_approved_tutors(): void
    {
        TutorProfile::factory()->create();          // pending
        TutorProfile::factory()->approved()->create();

        $this->assertCount(1, TutorProfile::approved()->get());
    }
}

<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SavedTutorTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_save_and_unsave_a_tutor(): void
    {
        $student = User::factory()->create(['role' => UserRole::Student]);
        $tutor = TutorProfile::factory()->approved()->create();

        // Save
        $this->actingAs($student)->post(route('student.saved.toggle', $tutor->slug))->assertRedirect();
        $this->assertDatabaseHas('saved_tutors', [
            'user_id' => $student->id, 'tutor_profile_id' => $tutor->id,
        ]);

        // Unsave (toggle again)
        $this->actingAs($student)->post(route('student.saved.toggle', $tutor->slug))->assertRedirect();
        $this->assertDatabaseMissing('saved_tutors', [
            'user_id' => $student->id, 'tutor_profile_id' => $tutor->id,
        ]);
    }

    public function test_saved_index_lists_saved_tutors(): void
    {
        $student = User::factory()->create(['role' => UserRole::Student]);
        $saved = TutorProfile::factory()->approved()->create();
        $notSaved = TutorProfile::factory()->approved()->create();
        $student->savedTutors()->attach($saved->id);

        $this->actingAs($student)->get(route('student.saved.index'))
            ->assertOk()
            ->assertSee($saved->user->name)
            ->assertDontSee($notSaved->user->name);
    }

    public function test_cannot_save_an_unapproved_tutor(): void
    {
        $student = User::factory()->create(['role' => UserRole::Student]);
        $pending = TutorProfile::factory()->create();   // pending

        $this->actingAs($student)->post(route('student.saved.toggle', $pending->slug))->assertNotFound();
    }

    public function test_non_student_cannot_save_tutors(): void
    {
        $tutorUser = User::factory()->create(['role' => UserRole::Tutor]);
        $tutor = TutorProfile::factory()->approved()->create();

        $this->actingAs($tutorUser)->post(route('student.saved.toggle', $tutor->slug))->assertForbidden();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $tutor = TutorProfile::factory()->approved()->create();

        $this->post(route('student.saved.toggle', $tutor->slug))->assertRedirect(route('login'));
    }
}

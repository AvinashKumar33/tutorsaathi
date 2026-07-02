<?php

namespace Tests\Feature;

use App\Enums\RequestStatus;
use App\Enums\ReviewStatus;
use App\Enums\UserRole;
use App\Filament\Resources\ReviewResource\Pages\ListReviews;
use App\Models\Review;
use App\Models\TuitionRequest;
use App\Models\TutorProfile;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    private function completedRequestForStudent(User $student): TuitionRequest
    {
        return TuitionRequest::factory()->create([
            'student_id' => $student->id,
            'tutor_profile_id' => TutorProfile::factory()->approved()->create()->id,
            'status' => RequestStatus::Completed,
        ]);
    }

    public function test_student_can_review_a_completed_request(): void
    {
        $student = User::factory()->create(['role' => UserRole::Student]);
        $request = $this->completedRequestForStudent($student);

        $this->actingAs($student)
            ->post(route('student.reviews.store', $request), [
                'rating' => 5,
                'comment' => 'Excellent tutor',
            ])->assertRedirect(route('student.requests.index'));

        $this->assertDatabaseHas('reviews', [
            'tuition_request_id' => $request->id,
            'rating' => 5,
            'status' => ReviewStatus::Pending->value,
        ]);
    }

    public function test_cannot_review_a_request_that_is_not_completed(): void
    {
        $student = User::factory()->create(['role' => UserRole::Student]);
        $request = TuitionRequest::factory()->create([
            'student_id' => $student->id,
            'status' => RequestStatus::Pending,
        ]);

        $this->actingAs($student)
            ->post(route('student.reviews.store', $request), ['rating' => 4])
            ->assertForbidden();
    }

    public function test_cannot_review_someone_elses_request(): void
    {
        $owner = User::factory()->create(['role' => UserRole::Student]);
        $request = $this->completedRequestForStudent($owner);

        $intruder = User::factory()->create(['role' => UserRole::Student]);

        $this->actingAs($intruder)
            ->post(route('student.reviews.store', $request), ['rating' => 1])
            ->assertForbidden();
    }

    public function test_cannot_review_the_same_request_twice(): void
    {
        $student = User::factory()->create(['role' => UserRole::Student]);
        $request = $this->completedRequestForStudent($student);
        Review::factory()->create([
            'tuition_request_id' => $request->id,
            'student_id' => $student->id,
            'tutor_profile_id' => $request->tutor_profile_id,
        ]);

        $this->actingAs($student)
            ->post(route('student.reviews.store', $request), ['rating' => 3])
            ->assertForbidden();
    }

    public function test_pending_reviews_do_not_affect_rating_but_approval_recomputes_it(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $tutor = TutorProfile::factory()->approved()->create();

        $review = Review::factory()->create([
            'tutor_profile_id' => $tutor->id,
            'rating' => 4,
            'status' => ReviewStatus::Pending,
        ]);

        // Pending → rating untouched.
        $this->assertSame(0, $tutor->fresh()->rating_count);

        Livewire::actingAs($admin)
            ->test(ListReviews::class)
            ->callTableAction('approve', $review);

        $tutor->refresh();
        $this->assertSame(1, $tutor->rating_count);
        $this->assertEquals(4.0, (float) $tutor->rating_avg);
        $this->assertDatabaseHas('admin_activity_logs', [
            'action' => 'review.approved',
            'subject_id' => $review->id,
        ]);
    }

    public function test_only_approved_reviews_show_on_public_profile(): void
    {
        $tutor = TutorProfile::factory()->approved()->create();
        Review::factory()->approved()->create(['tutor_profile_id' => $tutor->id, 'comment' => 'Great teaching style']);
        Review::factory()->create(['tutor_profile_id' => $tutor->id, 'comment' => 'Hidden pending review']);

        $this->get(route('tutors.show', $tutor->slug))
            ->assertOk()
            ->assertSee('Great teaching style')
            ->assertDontSee('Hidden pending review');
    }
}

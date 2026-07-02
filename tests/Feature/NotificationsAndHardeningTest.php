<?php

namespace Tests\Feature;

use App\Enums\RequestStatus;
use App\Enums\UserRole;
use App\Models\TuitionRequest;
use App\Models\TutorProfile;
use App\Models\User;
use App\Notifications\NewTuitionRequest;
use App\Notifications\RequestStatusUpdated;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class NotificationsAndHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_admins_are_notified_when_a_student_sends_a_request(): void
    {
        Notification::fake();

        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $inactiveAdmin = User::factory()->create(['role' => UserRole::Admin, 'is_active' => false]);
        $student = User::factory()->create(['role' => UserRole::Student]);
        $tutor = TutorProfile::factory()->approved()->create();

        $this->actingAs($student)->post(route('student.requests.store', $tutor->slug), [
            'student_name' => 'Ravi',
            'phone' => '9876543210',
            'mode' => 'home',
        ])->assertRedirect();

        Notification::assertSentTo($admin, NewTuitionRequest::class);
        Notification::assertNotSentTo($inactiveAdmin, NewTuitionRequest::class);
    }

    public function test_student_is_notified_when_tutor_updates_status(): void
    {
        Notification::fake();

        $tutor = TutorProfile::factory()->approved()->create();
        $student = User::factory()->create(['role' => UserRole::Student]);
        $request = TuitionRequest::factory()->create([
            'tutor_profile_id' => $tutor->id,
            'student_id' => $student->id,
            'status' => RequestStatus::Pending,
        ]);

        $this->actingAs($tutor->user)
            ->patch(route('tutor.requests.update', $request), ['status' => 'accepted'])
            ->assertRedirect();

        Notification::assertSentTo($student, RequestStatusUpdated::class);
    }

    public function test_security_headers_are_present(): void
    {
        $this->get(route('home'))
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }
}

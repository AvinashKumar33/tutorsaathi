<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\TutorProfile;
use App\Models\User;
use App\Notifications\ContactReleased;
use App\Notifications\NewTuitionRequest;
use App\Notifications\RequestStatusUpdated;
use App\Notifications\TutorVerified;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\SendQueuedNotifications;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class QueuedNotificationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_notifications_are_queueable(): void
    {
        foreach ([NewTuitionRequest::class, RequestStatusUpdated::class, ContactReleased::class, TutorVerified::class] as $class) {
            $this->assertContains(ShouldQueue::class, class_implements($class), "$class should be queued");
        }
    }

    public function test_sending_a_notification_pushes_a_job_to_the_queue(): void
    {
        Queue::fake();

        User::factory()->create(['role' => UserRole::Admin]);   // recipient of the lead
        $student = User::factory()->create(['role' => UserRole::Student]);
        $tutor = TutorProfile::factory()->approved()->create();

        $this->actingAs($student)->post(route('student.requests.store', $tutor->slug), [
            'student_name' => 'Ravi',
            'phone' => '9876543210',
            'mode' => 'home',
        ])->assertRedirect();

        // Queued notifications are dispatched as jobs rather than sent inline.
        Queue::assertPushed(SendQueuedNotifications::class);
    }
}

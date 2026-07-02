<?php

namespace Tests\Feature;

use App\Enums\RequestStatus;
use App\Enums\UserRole;
use App\Filament\Resources\TuitionRequestResource\Pages\ListTuitionRequests;
use App\Models\TuitionRequest;
use App\Models\TutorProfile;
use App\Models\User;
use App\Notifications\ContactReleased;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Tests\TestCase;

class TuitionRequestTest extends TestCase
{
    use RefreshDatabase;

    private function student(): User
    {
        return User::factory()->create(['role' => UserRole::Student]);
    }

    private function approvedTutor(): TutorProfile
    {
        return TutorProfile::factory()->approved()->create();
    }

    public function test_student_can_send_a_request_and_contact_starts_locked(): void
    {
        $student = $this->student();
        $tutor = $this->approvedTutor();

        $this->actingAs($student)
            ->post(route('student.requests.store', $tutor->slug), [
                'student_name' => 'Aarav Sharma',
                'phone' => '9876543210',
                'email' => 'aarav@example.com',
                'mode' => 'home',
                'message' => 'Need help with algebra',
            ])->assertRedirect(route('student.requests.index'));

        $this->assertDatabaseHas('tuition_requests', [
            'student_id' => $student->id,
            'tutor_profile_id' => $tutor->id,
            'status' => RequestStatus::Pending->value,
            'contact_released' => false,
        ]);
    }

    public function test_non_student_cannot_send_request(): void
    {
        $tutorUser = User::factory()->create(['role' => UserRole::Tutor]);
        $tutor = $this->approvedTutor();

        $this->actingAs($tutorUser)
            ->post(route('student.requests.store', $tutor->slug), [
                'student_name' => 'X', 'phone' => '9876543210', 'mode' => 'home',
            ])->assertForbidden();
    }

    public function test_tutor_sees_only_hints_before_release(): void
    {
        $tutor = $this->approvedTutor();
        $request = TuitionRequest::factory()->create([
            'tutor_profile_id' => $tutor->id,
            'student_name' => 'Aarav Sharma',
            'phone' => '9876500000',
            'email' => 'secret@example.com',
        ]);

        $response = $this->actingAs($tutor->user)->get(route('tutor.requests.show', $request));

        $response->assertOk()
            ->assertSee('Aarav')               // first-name hint
            ->assertDontSee('Sharma')          // full name hidden
            ->assertDontSee('9876500000')      // phone hidden
            ->assertDontSee('secret@example.com');
    }

    public function test_tutor_sees_full_contact_after_release(): void
    {
        $tutor = $this->approvedTutor();
        $request = TuitionRequest::factory()->released()->create([
            'tutor_profile_id' => $tutor->id,
            'student_name' => 'Aarav Sharma',
            'phone' => '9876500000',
            'email' => 'reveal@example.com',
        ]);

        $this->actingAs($tutor->user)->get(route('tutor.requests.show', $request))
            ->assertOk()
            ->assertSee('9876500000')
            ->assertSee('reveal@example.com')
            ->assertSee('Sharma');
    }

    public function test_tutor_cannot_view_another_tutors_request(): void
    {
        $requestForA = TuitionRequest::factory()->create([
            'tutor_profile_id' => $this->approvedTutor()->id,
        ]);

        $intruder = User::factory()->create(['role' => UserRole::Tutor]);
        TutorProfile::factory()->create(['user_id' => $intruder->id]);

        $this->actingAs($intruder)
            ->get(route('tutor.requests.show', $requestForA))
            ->assertForbidden();
    }

    public function test_contact_fields_are_hidden_in_array_serialization(): void
    {
        $request = TuitionRequest::factory()->create();

        $array = $request->toArray();

        $this->assertArrayNotHasKey('phone', $array);
        $this->assertArrayNotHasKey('email', $array);
        $this->assertArrayNotHasKey('student_name', $array);
        $this->assertArrayNotHasKey('message', $array);
    }

    public function test_admin_release_flags_audits_and_notifies_tutor(): void
    {
        Notification::fake();
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $tutor = $this->approvedTutor();
        $request = TuitionRequest::factory()->create(['tutor_profile_id' => $tutor->id]);

        Livewire::actingAs($admin)
            ->test(ListTuitionRequests::class)
            ->callTableAction('release', $request);

        $request->refresh();
        $this->assertTrue($request->contact_released);
        $this->assertSame($admin->id, $request->released_by);
        $this->assertDatabaseHas('admin_activity_logs', [
            'action' => 'lead.released',
            'subject_id' => $request->id,
        ]);
        Notification::assertSentTo($tutor->user, ContactReleased::class);
    }
}

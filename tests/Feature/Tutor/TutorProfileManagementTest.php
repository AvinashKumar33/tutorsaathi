<?php

namespace Tests\Feature\Tutor;

use App\Enums\UserRole;
use App\Models\Subject;
use App\Models\TutorDocument;
use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TutorProfileManagementTest extends TestCase
{
    use RefreshDatabase;

    private function tutorWithProfile(): array
    {
        $user = User::factory()->create(['role' => UserRole::Tutor]);
        $profile = TutorProfile::factory()->create(['user_id' => $user->id]);

        return [$user, $profile];
    }

    public function test_tutor_can_view_their_edit_page(): void
    {
        [$user] = $this->tutorWithProfile();

        $this->actingAs($user)->get(route('tutor.profile.edit'))->assertOk();
    }

    public function test_student_cannot_access_tutor_area(): void
    {
        $student = User::factory()->create(['role' => UserRole::Student]);

        $this->actingAs($student)->get(route('tutor.dashboard'))->assertForbidden();
    }

    public function test_tutor_can_update_profile_and_sync_subjects(): void
    {
        [$user, $profile] = $this->tutorWithProfile();
        $maths = Subject::create(['name' => 'Maths']);

        $this->actingAs($user)->put(route('tutor.profile.update'), [
            'headline' => 'Top Maths tutor',
            'teaching_mode' => 'online',
            'fee_type' => 'monthly',
            'fee_min' => 1000,
            'fee_max' => 3000,
            'subjects' => [$maths->id],
        ])->assertRedirect(route('tutor.profile.edit'));

        $profile->refresh();
        $this->assertSame('Top Maths tutor', $profile->headline);
        $this->assertTrue($profile->subjects->contains($maths));
    }

    public function test_fee_max_must_be_greater_than_fee_min(): void
    {
        [$user] = $this->tutorWithProfile();

        $this->actingAs($user)->from(route('tutor.profile.edit'))
            ->put(route('tutor.profile.update'), [
                'teaching_mode' => 'home',
                'fee_type' => 'monthly',
                'fee_min' => 5000,
                'fee_max' => 1000,
            ])->assertSessionHasErrors('fee_max');
    }

    public function test_document_upload_stores_on_private_disk(): void
    {
        Storage::fake('local');
        [$user, $profile] = $this->tutorWithProfile();

        $this->actingAs($user)->post(route('tutor.documents.store'), [
            'type' => 'id_proof',
            'file' => UploadedFile::fake()->create('aadhaar.pdf', 200, 'application/pdf'),
        ])->assertRedirect();

        $document = $profile->documents()->first();
        $this->assertNotNull($document);
        Storage::disk('local')->assertExists($document->path);
    }

    public function test_document_upload_rejects_unsafe_file_type(): void
    {
        Storage::fake('local');
        [$user] = $this->tutorWithProfile();

        $this->actingAs($user)->from(route('tutor.profile.edit'))
            ->post(route('tutor.documents.store'), [
                'type' => 'id_proof',
                'file' => UploadedFile::fake()->create('malware.exe', 100),
            ])->assertSessionHasErrors('file');
    }

    public function test_tutor_cannot_download_another_tutors_document(): void
    {
        Storage::fake('local');
        [$owner, $ownerProfile] = $this->tutorWithProfile();
        $document = TutorDocument::factory()->create(['tutor_profile_id' => $ownerProfile->id]);

        $intruder = User::factory()->create(['role' => UserRole::Tutor]);
        TutorProfile::factory()->create(['user_id' => $intruder->id]);

        $this->actingAs($intruder)
            ->get(route('tutor.documents.download', $document))
            ->assertForbidden();
    }
}

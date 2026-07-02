<?php

namespace Tests\Feature\Admin;

use App\Enums\TutorStatus;
use App\Enums\UserRole;
use App\Filament\Resources\TutorProfileResource\Pages\ListTutorProfiles;
use App\Models\TutorDocument;
use App\Models\TutorProfile;
use App\Models\User;
use App\Notifications\TutorVerified;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class TutorVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => UserRole::Admin]);
    }

    public function test_admin_can_approve_a_pending_tutor_and_action_is_audited(): void
    {
        Notification::fake();
        $admin = $this->admin();
        $tutor = TutorProfile::factory()->create(['status' => TutorStatus::Pending]);

        Livewire::actingAs($admin)
            ->test(ListTutorProfiles::class)
            ->callTableAction('approve', $tutor);

        $this->assertSame(TutorStatus::Approved, $tutor->refresh()->status);
        $this->assertDatabaseHas('admin_activity_logs', [
            'admin_id' => $admin->id,
            'action' => 'tutor.approved',
            'subject_id' => $tutor->id,
        ]);
        Notification::assertSentTo($tutor->user, TutorVerified::class);
    }

    public function test_admin_can_reject_with_reason(): void
    {
        Notification::fake();
        $admin = $this->admin();
        $tutor = TutorProfile::factory()->create(['status' => TutorStatus::Pending]);

        Livewire::actingAs($admin)
            ->test(ListTutorProfiles::class)
            ->callTableAction('reject', $tutor, ['reason' => 'Documents unclear']);

        $this->assertSame(TutorStatus::Rejected, $tutor->refresh()->status);
        $this->assertDatabaseHas('admin_activity_logs', [
            'action' => 'tutor.rejected',
            'subject_id' => $tutor->id,
        ]);
    }

    public function test_admin_can_download_tutor_document(): void
    {
        Storage::fake('local');
        $admin = $this->admin();
        $document = TutorDocument::factory()->create(['path' => 'tutor-documents/proof.pdf']);
        Storage::disk('local')->put('tutor-documents/proof.pdf', 'dummy');

        $this->actingAs($admin)
            ->get(route('admin.documents.download', $document))
            ->assertOk();
    }

    public function test_non_admin_cannot_download_tutor_document(): void
    {
        $tutor = User::factory()->create(['role' => UserRole::Tutor]);
        $document = TutorDocument::factory()->create();

        $this->actingAs($tutor)
            ->get(route('admin.documents.download', $document))
            ->assertForbidden();
    }
}

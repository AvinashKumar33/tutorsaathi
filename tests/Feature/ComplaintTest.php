<?php

namespace Tests\Feature;

use App\Enums\ComplaintStatus;
use App\Enums\UserRole;
use App\Filament\Resources\ComplaintResource\Pages\ListComplaints;
use App\Models\Complaint;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ComplaintTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_file_a_complaint(): void
    {
        $user = User::factory()->create(['role' => UserRole::Student]);

        $this->actingAs($user)->post(route('complaints.store'), [
            'subject' => 'Tutor did not show up',
            'message' => 'The demo class never happened.',
        ])->assertRedirect(route('complaints.index'));

        $this->assertDatabaseHas('complaints', [
            'user_id' => $user->id,
            'subject' => 'Tutor did not show up',
            'status' => ComplaintStatus::Open->value,
        ]);
    }

    public function test_complaint_requires_subject_and_message(): void
    {
        $user = User::factory()->create(['role' => UserRole::Tutor]);

        $this->actingAs($user)->from(route('complaints.create'))
            ->post(route('complaints.store'), ['subject' => ''])
            ->assertSessionHasErrors(['subject', 'message']);
    }

    public function test_user_only_sees_their_own_complaints(): void
    {
        $me = User::factory()->create(['role' => UserRole::Student]);
        $other = User::factory()->create(['role' => UserRole::Student]);
        Complaint::factory()->create(['user_id' => $me->id, 'subject' => 'My issue']);
        Complaint::factory()->create(['user_id' => $other->id, 'subject' => 'Someone elses issue']);

        $this->actingAs($me)->get(route('complaints.index'))
            ->assertOk()
            ->assertSee('My issue')
            ->assertDontSee('Someone elses issue');
    }

    public function test_guest_cannot_file_a_complaint(): void
    {
        $this->post(route('complaints.store'), [
            'subject' => 'x', 'message' => 'y',
        ])->assertRedirect(route('login'));
    }

    public function test_admin_can_moderate_a_complaint(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $complaint = Complaint::factory()->create(['status' => ComplaintStatus::Open]);

        Livewire::actingAs($admin)
            ->test(ListComplaints::class)
            ->callTableAction('moderate', $complaint, [
                'status' => ComplaintStatus::Resolved->value,
                'admin_note' => 'Sorted it out with the tutor.',
            ]);

        $complaint->refresh();
        $this->assertSame(ComplaintStatus::Resolved, $complaint->status);
        $this->assertNotNull($complaint->resolved_at);
        $this->assertDatabaseHas('admin_activity_logs', [
            'action' => 'complaint.updated',
            'subject_id' => $complaint->id,
        ]);
    }
}

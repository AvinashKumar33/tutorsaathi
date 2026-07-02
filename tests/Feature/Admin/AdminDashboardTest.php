<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_renders_with_stat_widgets(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Tutors awaiting verification')
            ->assertSee('Leads to release')
            ->assertSee('Reviews to moderate');
    }

    public function test_non_admin_cannot_see_admin_dashboard(): void
    {
        $student = User::factory()->create(['role' => UserRole::Student]);

        $this->actingAs($student)->get('/admin')->assertForbidden();
    }
}

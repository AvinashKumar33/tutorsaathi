<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Send each authenticated user to their role-specific dashboard.
     */
    public function __invoke(Request $request)
    {
        return match ($request->user()->role) {
            UserRole::Tutor => redirect()->route('tutor.dashboard'),
            UserRole::Admin => redirect()->route('filament.admin.pages.dashboard'),
            default => redirect()->route('student.dashboard'),
        };
    }
}

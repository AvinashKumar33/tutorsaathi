<?php

namespace App\Http\Controllers\Tutor;

use App\Enums\RequestStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $profile = $request->user()->tutorProfile()
            ->withCount([
                'subjects',
                'classLevels',
                'documents',
                'tuitionRequests',
                'tuitionRequests as pending_requests_count' => fn ($q) => $q->where('status', RequestStatus::Pending),
            ])
            ->firstOrFail();

        return view('tutor.dashboard', compact('profile'));
    }
}

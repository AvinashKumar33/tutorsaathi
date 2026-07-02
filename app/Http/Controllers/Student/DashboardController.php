<?php

namespace App\Http\Controllers\Student;

use App\Enums\RequestStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $base = $request->user()->tuitionRequests();

        return view('student.dashboard', [
            'total' => (clone $base)->count(),
            'pending' => (clone $base)->where('status', RequestStatus::Pending)->count(),
            'accepted' => (clone $base)->where('status', RequestStatus::Accepted)->count(),
            'completed' => (clone $base)->where('status', RequestStatus::Completed)->count(),
            'recent' => (clone $base)
                ->with(['tutorProfile.user:id,name', 'subject:id,name'])
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}

<?php

namespace App\Http\Controllers\Student;

use App\Enums\RequestStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Student\StoreTuitionRequest;
use App\Models\City;
use App\Models\ClassLevel;
use App\Models\Subject;
use App\Models\TutorProfile;
use App\Models\User;
use App\Notifications\NewTuitionRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class TuitionRequestController extends Controller
{
    public function index(Request $request): View
    {
        $requests = $request->user()->tuitionRequests()
            ->with(['tutorProfile.user:id,name', 'subject:id,name', 'review'])
            ->latest()
            ->paginate(15);

        return view('student.requests.index', compact('requests'));
    }

    public function create(string $slug): View
    {
        $tutor = $this->approvedTutor($slug);

        return view('student.requests.create', [
            'tutor' => $tutor,
            'subjects' => Subject::active()->orderBy('name')->get(),
            'classLevels' => ClassLevel::active()->orderBy('sort_order')->get(),
            'cities' => City::active()->orderBy('name')->get(),
            'student' => auth()->user()->studentProfile,
        ]);
    }

    public function store(StoreTuitionRequest $request, string $slug): RedirectResponse
    {
        $tutor = $this->approvedTutor($slug);

        $tuitionRequest = $tutor->tuitionRequests()->create([
            ...$request->validated(),
            'student_id' => $request->user()->id,
            'status' => RequestStatus::Pending,
            'contact_released' => false,
        ]);

        // Business rule: admins receive the full lead first, before any release.
        $admins = User::where('role', UserRole::Admin)->where('is_active', true)->get();
        Notification::send($admins, new NewTuitionRequest($tuitionRequest));

        return redirect()
            ->route('student.requests.index')
            ->with('status', 'request-sent');
    }

    /**
     * Requests can only be sent to approved (publicly visible) tutors.
     */
    private function approvedTutor(string $slug): TutorProfile
    {
        return TutorProfile::approved()
            ->with('user:id,name')
            ->where('slug', $slug)
            ->firstOrFail();
    }
}

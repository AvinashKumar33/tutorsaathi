<?php

namespace App\Http\Controllers\Tutor;

use App\Enums\RequestStatus;
use App\Http\Controllers\Controller;
use App\Models\TuitionRequest;
use App\Notifications\RequestStatusUpdated;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RequestInboxController extends Controller
{
    public function index(Request $request): View
    {
        $profile = $request->user()->tutorProfile()->firstOrFail();

        $requests = $profile->tuitionRequests()
            ->with(['subject:id,name', 'classLevel:id,name', 'city:id,name'])
            ->latest()
            ->paginate(15);

        return view('tutor.requests.index', compact('requests'));
    }

    public function show(Request $request, TuitionRequest $tuitionRequest): View
    {
        $this->authorize('view', $tuitionRequest);

        $tuitionRequest->load(['subject:id,name', 'classLevel:id,name', 'city:id,name']);

        // The view renders full contact only when this is true.
        $canSeeContact = $tuitionRequest->contactVisibleTo($request->user());

        return view('tutor.requests.show', compact('tuitionRequest', 'canSeeContact'));
    }

    public function updateStatus(Request $request, TuitionRequest $tuitionRequest): RedirectResponse
    {
        $this->authorize('manage', $tuitionRequest);

        $validated = $request->validate([
            'status' => ['required', Rule::in([
                RequestStatus::Accepted->value,
                RequestStatus::Rejected->value,
                RequestStatus::Completed->value,
            ])],
        ]);

        $tuitionRequest->update(['status' => $validated['status']]);

        $tuitionRequest->student->notify(new RequestStatusUpdated($tuitionRequest));

        return back()->with('status', 'request-updated');
    }
}

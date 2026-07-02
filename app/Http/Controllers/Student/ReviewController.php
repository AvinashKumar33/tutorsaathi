<?php

namespace App\Http\Controllers\Student;

use App\Enums\RequestStatus;
use App\Enums\ReviewStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Student\StoreReviewRequest;
use App\Models\TuitionRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function create(Request $request, TuitionRequest $tuitionRequest): View
    {
        $this->ensureReviewable($request, $tuitionRequest);

        $tuitionRequest->load('tutorProfile.user:id,name');

        return view('student.reviews.create', ['request' => $tuitionRequest]);
    }

    public function store(StoreReviewRequest $request, TuitionRequest $tuitionRequest): RedirectResponse
    {
        $this->ensureReviewable($request, $tuitionRequest);

        $tuitionRequest->review()->create([
            'student_id' => $request->user()->id,
            'tutor_profile_id' => $tuitionRequest->tutor_profile_id,
            'rating' => $request->validated('rating'),
            'comment' => $request->validated('comment'),
            'status' => ReviewStatus::Pending,
        ]);

        return redirect()
            ->route('student.requests.index')
            ->with('status', 'review-submitted');
    }

    /**
     * A review is allowed only on the student's OWN, COMPLETED request that
     * hasn't been reviewed yet.
     */
    private function ensureReviewable(Request $request, TuitionRequest $tuitionRequest): void
    {
        abort_unless($tuitionRequest->student_id === $request->user()->id, 403);
        abort_unless($tuitionRequest->status === RequestStatus::Completed, 403);
        abort_if($tuitionRequest->review()->exists(), 403, 'This request has already been reviewed.');
    }
}

<?php

namespace App\Services;

use App\Models\TutorProfile;

class RatingService
{
    /**
     * Recompute a tutor's denormalised rating from their APPROVED reviews only.
     * Called whenever a review is approved or rejected.
     */
    public function recompute(TutorProfile $tutor): void
    {
        $approved = $tutor->reviews()->approved();

        $tutor->forceFill([
            'rating_avg' => round((float) $approved->avg('rating'), 2),
            'rating_count' => $approved->count(),
        ])->save();
    }
}

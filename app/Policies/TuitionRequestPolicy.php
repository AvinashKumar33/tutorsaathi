<?php

namespace App\Policies;

use App\Models\TuitionRequest;
use App\Models\User;

class TuitionRequestPolicy
{
    /**
     * The student who created it, or the tutor it targets, may view it.
     * (Admins bypass via Gate::before.) Prevents IDOR on show routes.
     */
    public function view(User $user, TuitionRequest $request): bool
    {
        return $this->ownsAsStudent($user, $request)
            || $this->ownsAsTutor($user, $request);
    }

    /**
     * Only the owning tutor can change the request lifecycle
     * (accept / reject / complete).
     */
    public function manage(User $user, TuitionRequest $request): bool
    {
        return $this->ownsAsTutor($user, $request);
    }

    private function ownsAsStudent(User $user, TuitionRequest $request): bool
    {
        return $user->id === $request->student_id;
    }

    private function ownsAsTutor(User $user, TuitionRequest $request): bool
    {
        return $user->id === $request->tutorProfile?->user_id;
    }
}

<?php

namespace App\Policies;

use App\Models\Assessment;
use App\Models\User;

class AssessmentPolicy
{
    /**
     * Determine whether the user can view the assessment.
     */
    public function view(User $user, Assessment $assessment): bool
    {
        return $user->isAdmin()
            || ($user->isDoctor()
                && $user->doctor_id !== null
                && $assessment->visit->doctor_id === $user->doctor_id);
    }

    /**
     * Determine whether the user can update the assessment.
     */
    public function update(User $user, Assessment $assessment): bool
    {
        return $this->view($user, $assessment);
    }
}

<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Visit;

class VisitPolicy
{
    /**
     * Determine whether the user can view the visit.
     */
    public function view(User $user, Visit $visit): bool
    {
        return $user->isAdmin() || ($user->isDoctor() && $user->doctor_id !== null && $visit->doctor_id === $user->doctor_id);
    }

    /**
     * Determine whether the user can create an assessment for the visit.
     */
    public function createAssessment(User $user, Visit $visit): bool
    {
        return $this->view($user, $visit);
    }
}

<?php

namespace App\Http\Requests;

class UpdateAssessmentRequest extends StoreAssessmentRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $assessment = $this->route('assessment');

        return $assessment !== null && (bool) $this->user()?->can('update', $assessment);
    }
}

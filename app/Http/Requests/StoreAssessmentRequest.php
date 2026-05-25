<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreAssessmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $visit = $this->route('visit');

        return $visit !== null && (bool) $this->user()?->can('createAssessment', $visit);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'chief_complaint' => ['required', 'string'],
            'blood_pressure' => ['required', 'string', 'max:32'],
            'body_temperature' => ['required', 'numeric', 'between:30,45'],
            'body_weight' => ['required', 'numeric', 'between:1,300'],
            'initial_diagnosis' => ['required', 'string', 'max:255'],
            'therapy' => ['required', 'string'],
            'doctor_notes' => ['nullable', 'string'],
        ];
    }
}

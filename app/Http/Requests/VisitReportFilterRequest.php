<?php

namespace App\Http\Requests;

use App\Models\Visit;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VisitReportFilterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('view-reports');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'patient_name' => ['nullable', 'string', 'max:255'],
            'visit_date' => ['nullable', 'date'],
            'doctor_id' => ['nullable', 'exists:doctors,id'],
            'diagnosis' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in([
                Visit::STATUS_REGISTERED,
                Visit::STATUS_ASSESSED,
                Visit::STATUS_CANCELLED,
            ])],
        ];
    }
}
